import { $ } from "@src/common.js";

export default class Header_slider {
  constructor() {
    this.header = document.querySelector("header");
    this.adminPanel = $(this.header).find(".admin-panel");
    this.upper = $(this.header).find(".upper");
    this.middle = $(this.header).find(".middle");
    this.bottom = $(this.header).find(".bottom");

    this.headerBottom = this.header.offsetTop + this.header.offsetHeight;

    this.header_slide_up =
      (this.adminPanel?.offsetHeight ?? 0) +
      (this.upper?.offsetHeight ?? 0) +
      (this.bottom?.offsetHeight ?? 0);

    this.middle_slide_down = this.bottom.offsetHeight;
    this.bottom_slide_up = "-180px";

    this.prevScrollpos = window.pageYOffset;

    window.onscroll = this.scroll.bind(this);
  }
  scroll() {
    const currentScrollPos = window.pageYOffset;
    if (
      this.prevScrollpos > currentScrollPos ||
      currentScrollPos < this.headerBottom
    ) {
      this.header.style.top = "0";
      this.middle.style.transform = `translateY(0)`;
      this.bottom.style.transform = `translateY(0)`;
    } else {
      this.header.style.top = -1 * this.header_slide_up + "px";

      const height = this.middle_slide_down + "px";
      this.middle.style.transform = `translateY(${height})`;

      const bottom_height = this.bottom_slide_up;
      this.bottom.style.transform = `translateY(${bottom_height})`;
    }
    this.prevScrollpos = currentScrollPos;
  }
}
