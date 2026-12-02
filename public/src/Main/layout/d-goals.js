"use strict";

function sendGoal(goal_YM, goal_GA) {
  var comment =
    arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : "";
  try {
    if (goal_YM !== "" && typeof window.YM === "function") {
      window.YM(7715905, "reachGoal", goal_YM);
    } else if (goal_YM !== "") {
      console.warn("[d-goals.js] Yandex Metrika (ym) is not loaded yet");
    }
  } catch (e) {
    console.log("[d-goals.js] Error:" + e);
  }
}

function setGoal(event, selector, params) {
  let elements = document.querySelectorAll(selector);
  let goal_YM = params[0] !== undefined ? params[0] : "";
  let comment = params.length > 2 && params[2] !== undefined ? params[2] : "";

  Array.from(elements).forEach((element) => {
    element.addEventListener(event, function (e) {
      sendGoal(goal_YM, comment);
      console.log(params);
    });
  });
}

console.log("[d-goals.js] Load: ok");
document.addEventListener("click", function (e) {
  if (e.target.id === "callme") {
    sendGoal("call_me_submit", "Заполнение формы напишите свой вопрос");
    sendGoal("call_back_form_submit", "Отправка позвоните мне");
    console.log("call_me_submit");
  }
});
setGoal("click", "button#call-me", [
  "call_me_click",
  "/call_me_click",
  "Нажатие позвоните мне",
]);

setGoal("submit", ".feedback-form form", [
  "form_footer",
  "/form_footer",
  "Заполнение формы напишите свой вопрос",
]);
setGoal("click", "button#fixed-call-me", [
  "call_back_icon_click",
  "/call_back_icon_click",
  "Нажатие телефона",
]);
