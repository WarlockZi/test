import "./sync_manual.scss";
import SyncManualApp from "@src/Admin/Pages/syncmanual/components/SyncManualApp.js";
import { post } from "@src/common.js";

export default class syncmanual {
  constructor() {
    this.init().then();
  }

  async init() {
    const props = await post("/adminsc/syncmanual/api");
    const app = new SyncManualApp(".sync-manual", props);

    return () => app.destroy();
  }
}
