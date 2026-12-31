import { $, newObjAndFiles2FormData, post } from "../../../common.js";
import Dnd from "../../../components/dnd/dnd.js";
import MyQuills from "@src/components/quill/MyQuills.js";

export default class product {
  constructor() {
    new Dnd($("[dnd]").first(), this.addMainImage.bind(this));
    // debugger;
    new MyQuills();
  }
  async addMainImage(files) {
    const url = "/adminsc/product/saveMainImage";
    const data = newObjAndFiles2FormData(this.DTO(), files[0]);
    const imageContainer = $("img.main-image").first();

    const res = await post(url, data);
    if (res?.mainImage) {
      imageContainer.src = res?.mainImage + "?" + Date.now();
    }
  }
  DTO() {
    return {
      productSId: $("[data-sid]").first()?.dataset.sid,
    };
  }
}
