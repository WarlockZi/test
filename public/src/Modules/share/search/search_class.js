import "./search.scss";
import { createEl, debounce } from "@src/common.js";
import { ael } from "@src/constants.js";
import find from "@src/Modules/share/search/find.js";
import YM from "../../main/YM/YM.js";

export default class Search_class {
  constructor(admin = false, inputEl) {
    this.admin = admin;
    this.f = find;
    this.inputEl = inputEl;

    if (!this.inputEl) return;

    document.addEventListener("click", () => {
      this.result.innerHTML = "";
      this.inputEl.value = "";
    });
    this.result = this.inputEl.closest(".search-wrap").querySelector(".result");

    this.debouncedKeyUp = debounce(this.find, 800);
    this.inputEl[ael]("keyup", this.debouncedKeyUp.bind(this));
  }

  async find(e) {
    YM("click_search");

    await this.f(e);
  }

  createLi(row) {
    const { id, slug, name, art, mainImage, deleted_at } = row || {};

    const li = createEl("li");
    const a = createEl("a");

    a.href = this.admin ? `/adminsc/product/edit/${id}` : `/product/${slug}`;

    if (deleted_at) {
      a.classList.add("deleted");
    }

    const img = this.createImage(mainImage);
    const nameEl = createEl("div", "name", name || "Без названия");
    const artEl = createEl("div", "art", art || "-");

    a.append(img, artEl, nameEl);
    li.appendChild(a);

    return li;
  }

  createImage(src) {
    const fallback = "/storage/app/srvc/nophoto.png";
    const img = createEl("img");
    img.src = src || fallback;
    img.onerror = () => (img.src = fallback);
    return img;
  }
}
