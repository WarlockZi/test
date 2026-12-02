import "@modules/main/header_slider/header_slider.js";

import "./d-goals.js";
import lazyLoad from "@src/Main/lazyLoad.js";
import Header_slider from "@src/Modules/main/header_slider/header_slider.js";
import Feed_back from "@src/Modules/main/feed_back/feed_back.js";

document.addEventListener("DOMContentLoaded", async function () {
  lazyLoad(".guest-menu", "main/login");
  lazyLoad("#cartLogin", "main/login");

  lazyLoad(".hoist", "share/hoist");
  lazyLoad(".feedback", "main/feed_back");

  lazyLoad("#call-me", "main/call_me");
  lazyLoad("#fixed-call-me", "main/call_me");
  lazyLoad("#burger-call-me", "main/call_me");

  lazyLoad("#search", "share/search");

  lazyLoad("#cache-clear", "share/clear_cache");

  lazyLoad("#ham", "main/mobile_menu");

  lazyLoad(".header-catalog-menu__wrap", "share/header_categories");

  new Header_slider();

  new Feed_back();
});
