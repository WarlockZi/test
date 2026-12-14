import { $, post } from "@src/common.js";

export default class Callbacks {
  constructor() {
    this.product_sid = $(".item-wrap").first()?.dataset?.sid;
    this.table = null;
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
    const unitId = target.dataset.id;
    const cells = this.getTargetCells(table, unitId);

    const basePrice = this.getBasePriceFrom1s(table);
    if (!basePrice && basePrice !== 0) return;

    const [dividerVal, multiplierVal] = this.handleMutualExclusion(
      target,
      cells,
    );

    const newPrice = this.setNewPrice(
      basePrice,
      dividerVal,
      multiplierVal,
      cells,
    );

    this.sendUpdateToServer(
      unitId,
      dividerVal,
      multiplierVal,
      parseFloat(newPrice),
    );
  }
  handleMutualExclusion(target, cells) {
    const targetField = target?.dataset?.field;
    if (!targetField) return;

    const isDividerTarget = targetField === this.FIELDS.DIVIDER;
    const isMultiplierTarget = targetField === this.FIELDS.MULTIPLIER;

    if (isDividerTarget) {
      cells.multiplier.innerText = "";
    } else if (isMultiplierTarget) {
      cells.divider.innerText = "";
    }

    const dividerVal = cells.divider?.innerText
      ? parseFloat(cells.divider.innerText)
      : null;
    const multiplierVal = cells.multiplier?.innerText
      ? parseFloat(cells.multiplier.innerText)
      : null;
    return [dividerVal, multiplierVal];
  }
  sendUpdateToServer(unitId, divider, multiplier, price) {
    const dto = {
      productId: this.product_sid,
      unitId,
      divider: divider,
      multiplier: multiplier,
      price,
    };

    post("/adminsc/product/changemultiplier", dto);
  }
  getTargetCells(table, unitId) {
    const initCells = Array.from(
      document.querySelectorAll(`[data-row][data-id='${unitId}']`),
    );
    return {
      price: table.getCellByDataField(initCells, this.FIELDS.PRICE),
      divider: table.getCellByDataField(initCells, this.FIELDS.DIVIDER),
      multiplier: table.getCellByDataField(initCells, this.FIELDS.MULTIPLIER),
    };
  }
  getBasePriceFrom1s(table) {
    const rows = table.getRows();
    const rowList = Object.values(rows);
    for (const row of rowList) {
      const from1sCell = table.getCellByDataField(row, this.FIELDS.FROM_1S);
      if (from1sCell?.innerText) {
        const priceCell = table.getCellByDataField(row, this.FIELDS.PRICE);
        return parseFloat(priceCell?.innerText) || null;
      }
    }
    return null;
  }

  setNewPrice(basePrice, divider, multiplier, cells) {
    if (!basePrice) return "0.00";

    let calculatedPrice = basePrice;

    if (divider && divider > 0) {
      calculatedPrice = basePrice / divider;
    } else if (multiplier && multiplier > 0) {
      calculatedPrice = basePrice * multiplier;
    }
    const newPrice = calculatedPrice.toFixed(2);

    if (cells.price) {
      cells.price.innerText = newPrice;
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
