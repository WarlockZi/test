import Component from "@src/Admin/Pages/syncmanual/components/Component.js";

export default class LogDisplay extends Component {
  constructor(props) {
    super(props);
    this.container = props.container;
    this.logs = props.logs || [];

    this.init();
  }

  init() {
    this.loadLogsFromDOM();
    this.render();
  }
  loadLogsFromDOM() {
    const existingLogs = this.container.querySelectorAll(".log-string");

    if (existingLogs.length > 0) {
      const domLogs = Array.from(existingLogs).map((el) => el.innerText);

      this.logs = [...this.logs, ...domLogs];
      this.lastRenderedLength = this.logs.length;
    }
  }
  render() {
    this.container.innerHTML = "";

    this.logs.forEach((log) => {
      const messageDiv = document.createElement("div");
      messageDiv.classList.add("log-string");
      messageDiv.innerText = log;
      this.container.append(messageDiv);
    });
  }

  addLog(message) {
    this.logs = [...this.logs, message];
    this.render();
  }

  clear() {
    this.logs = [];
    this.lastRenderedLength = 0;
    this.container.innerHTML = "";
    this.render();
  }
}
