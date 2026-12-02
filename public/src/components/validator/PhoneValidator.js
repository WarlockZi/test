import BaseValidator from "@src/components/validator/BaseValidator.js";

export default class PhoneValidator extends BaseValidator {
  constructor(rules) {
    super(rules);

    this.phone = "";
    this.min = 10;
  }
  validate(phone) {
    this.phone = decodeURI(phone); //иначе русские буквы после @ шифруются в url
    const replacePattern = /[0-9\-\_\+\(\)]*/;
    if (!this.phone.length) {
      this._errors.push("Поле не должно быть пустым");
    }
    if (this.phone.replace(replacePattern, "").length) {
      this._errors.push("Разрешены цифры, +, -, (), _");
    }
    if (this.phone.length < this.min) {
      this._errors.push(`Длина меньше ${this.min} символов`);
    }

    return this;
  }
}
