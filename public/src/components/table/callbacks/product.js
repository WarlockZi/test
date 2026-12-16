import { $, post } from "@src/common.js";

export default class Callbacks {
  constructor() {
    this.product_sid = $(".item-wrap").first()?.dataset?.sid;
    this.FIELDS = {
      FROM_1S: "from_1s",
      PRICE: "price",
      DIVIDER: "divider",
      MULTIPLIER: "multiplier",
    };
  }
  getRowCells(table, prev) {
    return table.getRowCells(prev);
  }
  setCellsId(cells, next) {
    [].forEach.call(cells, (cell) => (cell.dataset.id = next));
  }
  changeUnitDTO(detail) {
    return {
      productId: this.product_sid,
      prevUnitId: detail?.prev,
      nextUnitId: detail?.next,
    };
  }

  async changeunit(target, table, detail) {
    const prev = detail.prev;
    const next = detail.next;
    const cells = this.getRowCells(table, prev);

    this.setCellsId(cells, next);

    const url = `/adminsc/product/changeunit`;
    const dto = this.changeUnitDTO(detail);
    const res = await post(url, dto);
  }

  changemultiplier(target, table) {
    this.target = target;
    this.table = table;
    this.unitId = target.dataset.id;
    this.cells = this.getTargetCells();

    const basePrice = this.getBasePriceFrom1s();
    if (!basePrice && basePrice !== 0) return;

    this.handleMutualExclusion();

    const newPrice = this.setNewPrice(basePrice);

    this.sendUpdateToServer(parseFloat(newPrice));
  }
  handleMutualExclusion() {
    const targetField = this.target?.dataset?.field;
    if (!targetField) return;

    const isDividerTarget = targetField === this.FIELDS.DIVIDER;
    const isMultiplierTarget = targetField === this.FIELDS.MULTIPLIER;

    if (isDividerTarget) {
      this.cells.multiplier.innerText = "";
    } else if (isMultiplierTarget) {
      this.cells.divider.innerText = "";
    }

    this.dividerVal = this.cells.divider?.innerText
      ? parseInt(this.cells.divider.innerText)
      : null;
    this.multiplierVal = this.cells.multiplier?.innerText
      ? parseInt(this.cells.multiplier.innerText)
      : null;
  }
  sendUpdateToServer(price) {
    const dto = {
      productId: this.product_sid,
      unitId: this.unitId,
      divider: this.dividerVal,
      multiplier: this.multiplierVal,
      price,
    };

    post("/adminsc/product/changemultiplier", dto);
  }
  getTargetCells() {
    const initCells = Array.from(
      document.querySelectorAll(`[data-row][data-id='${this.unitId}']`),
    );
    return {
      price: this.table.getCellByDataField(initCells, this.FIELDS.PRICE),
      divider: this.table.getCellByDataField(initCells, this.FIELDS.DIVIDER),
      multiplier: this.table.getCellByDataField(
        initCells,
        this.FIELDS.MULTIPLIER,
      ),
    };
  }
  getBasePriceFrom1s() {
    const rows = this.table.getRows();
    const rowList = Object.values(rows);
    for (const row of rowList) {
      const from1sCell = this.table.getCellByDataField(
        row,
        this.FIELDS.FROM_1S,
      );
      if (from1sCell?.innerText) {
        const priceCell = this.table.getCellByDataField(row, this.FIELDS.PRICE);
        return parseFloat(priceCell?.innerText) || null;
      }
    }
    return null;
  }

  setNewPrice(basePrice) {
    if (!basePrice) return "0.00";

    let calculatedPrice = basePrice;

    if (this.dividerVal && this.dividerVal > 0) {
      calculatedPrice = basePrice / this.dividerVal;
    } else if (this.multiplierVal && this.multiplierVal > 0) {
      calculatedPrice = basePrice * this.multiplierVal;
    }
    const newPrice = calculatedPrice.toFixed(2);

    if (this.cells.price) {
      this.cells.price.innerText = newPrice;
    }
    return newPrice;
  }

  async changeisshippable(target, table, detail) {
    const productId = this.product_sid;
    const unitId = +target.parentNode.dataset.id;
    const isShippable = +target.checked;
    const dto = {
      productId,
      unitId,
      isShippable,
    };

    const res = post("/adminsc/product/changeisshippable", dto);
  }

  callMethod(methodName, args) {
    if (typeof this[methodName] === "function") {
      this[methodName](...args);
    } else {
      console.log(`Method ${methodName} not found`);
    }
  }
}
