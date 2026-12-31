import { post } from "@src/common.js";

export default async function find(e) {
  const target = e.target;
  this.result.innerHTML = "";

  const text = target.value;
  if (!text) return false;
  const res = await post("/search", { text });
  if (res?.found) {
    this.result.style.display = "initial";
    res?.found.map((row) => {
      this.result.append(this.createLi(row));
    });
  }
}
