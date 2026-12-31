export default class Mobile_menu {
  constructor(trigger) {
    this.trigger = trigger;
    this.menu = document.querySelector(".nav-drill");
    if (!this.trigger) return;

    this.navItems = this.menu.querySelectorAll(".nav-expand");
    this.backLinkTemplate = `
      <li class="nav-item nav-back-item">
        <div class="nav-link nav-back-link" role="button" tabindex="0">
          <span class="chevron-left">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960" fill="currentColor">
              <path d="M522-480 333-669l51-51 240 240-240 240-51-51 189-189Z"/>
            </svg>
          </span>
          <span>Назад</span>
        </div>
      </li>`;

    this.init();
  }

  init() {
    this.navItems.forEach((item) => {
      const content = item.querySelector(".nav-expand-content");
      const trigger = item.querySelector(".nav-link:not(.nav-back-link)");

      if (content && !content.querySelector(".nav-back-link")) {
        content.insertAdjacentHTML("afterbegin", this.backLinkTemplate);
      }
      const backlink = item.querySelector(".nav-link.nav-back-link");
      if (backlink) {
        backlink.addEventListener("click", () => {
          item.classList.toggle("active");
        });
      }

      if (trigger) {
        trigger.addEventListener("click", (e) => {
          e.preventDefault();
          item.classList.toggle("active");
        });
      }
    });

    this.trigger.addEventListener("mouseover", this.open.bind(this));
    this.trigger.addEventListener("mouseleave", this.close.bind(this));
    this.menu.addEventListener("mouseover", this.open.bind(this));
    this.menu.addEventListener("mouseleave", this.close.bind(this));
  }
  close() {
    this.menu.classList.remove("slide-in");
  }
  open() {
    this.menu.classList.add("slide-in");
  }

  destroy() {
    this.trigger.removeEventListener("mouseover", this.open);
    this.trigger.removeEventListener("mouseleave", this.close);
    this.menu.removeEventListener("mouseover", this.open);
    this.menu.removeEventListener("mouseleave", this.close);
  }
}

// export default class Mobile_menu {
//   constructor(HTMLElement) {
//     this.navExpand = [].slice.call(document.querySelectorAll(".nav-expand"));
//     if (!this.navExpand) return;
//
//     this.HTMLElement = HTMLElement;
//     this.backLink = `<li class="nav-item">
//
// 	<div
// 	class="nav-link nav-back-link"
// 	>
// 	<span class="chevron-left">
// 	<svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#FFFFFF"><path d="M522-480 333-669l51-51 240 240-240 240-51-51 189-189Z"/></svg>
// 	</span>
// 		Назад
// 	</div>
// </li>`;
//
//     this.navExpand.forEach((item) => {
//       item
//         .querySelector(".nav-expand-content")
//         .insertAdjacentHTML("afterbegin", this.backLink);
//       item
//         .querySelector(".nav-link")
//         .addEventListener("click", () => item.classList.add("active"));
//       item
//         .querySelector(".nav-back-link")
//         .addEventListener("click", () => item.classList.remove("active"));
//     });
//
//     this.HTMLElement.addEventListener("click", this.open.bind(this));
//   }
//   open() {
//     document.body.classList.toggle("nav-is-toggled");
//   }
// }
