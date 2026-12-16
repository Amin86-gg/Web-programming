const list = document.querySelector("#list");
const statusLine = document.querySelector("#status");
const form = document.querySelector("#add-form");
const reloadButton = document.querySelector("#reload");
let courses = [];
let token = null;

function showStatus(text, type) {
  statusLine.textContent = text;
  statusLine.className = "status status-" + type;
}

async function callApi(options) {
  let response;
  try {
    response = await fetch("api-courses.php", options);
  } catch (error) {
    throw new Error("Сервер недоступен. Проверьте, что Open Server запущен.");
  }
  let data;
  try {
    data = await response.json();
  } catch (error) {
    throw new Error("Сервер ответил не JSON (код " + response.status + ").");
  }
  if (!response.ok) {
    throw new Error(data.error || "Ошибка " + response.status);
  }
  return data;
}

function postJson(body) {
  return callApi({
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-Token": token || "",
    },
    body: JSON.stringify(body),
  });
}

function drawCourses() {
  list.replaceChildren();
  if (courses.length === 0) {
    const empty = document.createElement("p");
    empty.textContent = "Курсов пока нет.";
    list.appendChild(empty);
    return;
  }
  courses.forEach((course) => {
    const item = document.createElement("div");
    item.className = "api-item";

    const level = document.createElement("span");
    level.className = "level";
    level.textContent = course.level;

    const title = document.createElement("h3");
    title.textContent = course.title;

    const text = document.createElement("p");
    text.textContent = course.content;

    const removeButton = document.createElement("button");
    removeButton.type = "button";
    removeButton.className = "btn-light";
    removeButton.textContent = "Удалить";
    removeButton.addEventListener("click", () => removeCourse(course));

    item.append(level, title, text, removeButton);
    list.appendChild(item);
  });
}

async function loadCourses() {
  showStatus("Загружаем курсы…", "wait");
  try {
    const data = await callApi({ method: "GET" });
    courses = data.courses;
    token = data.token;
    drawCourses();
    if (courses.length === 0) {
      showStatus("Список пуст.", "empty");
    } else {
      showStatus("Загружено курсов: " + courses.length, "ok");
    }
  } catch (error) {
    showStatus(error.message, "error");
  }
}

async function removeCourse(course) {
  if (!confirm("Удалить курс «" + course.title + "»?")) {
    return;
  }
  showStatus("Удаляем…", "wait");
  try {
    await postJson({ action: "delete", id: course.id });
    courses = courses.filter((item) => item.id !== course.id);
    drawCourses();
    showStatus("Курс удалён.", "ok");
  } catch (error) {
    showStatus(error.message, "error");
  }
}

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const fields = new FormData(form);
  showStatus("Сохраняем…", "wait");
  try {
    const data = await postJson({
      action: "create",
      title: fields.get("title"),
      content: fields.get("content"),
      level: fields.get("level"),
    });
    courses.unshift(data.course);
    drawCourses();
    form.reset();
    showStatus("Курс добавлен.", "ok");
  } catch (error) {
    showStatus(error.message, "error");
  }
});

reloadButton.addEventListener("click", loadCourses);
loadCourses();
