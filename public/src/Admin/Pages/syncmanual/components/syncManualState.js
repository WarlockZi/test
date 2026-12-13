export default class SyncManualState {
  constructor(props) {
    this.listeners = [];
    this.state = {
      isLoading: {
        startSync: false,
        deleteFiles: false,
        loadCategories: false,
        loadProducts: false,
        loadPrices: false,
        cleanSuccessLog: false,
      },
      noFiles: !props?.loadFiles.import && !props?.loadFiles.offer,
      files: {
        import: props?.loadFiles.import ?? false,
        offer: props?.loadFiles.offer ?? false,
      },
      logs: props?.logLines ?? [],
      dndVisible: true,
    };
  }

  getState() {
    return { ...this.state };
  }

  setState(updater) {
    this.state =
      typeof updater === "function"
        ? updater(this.state)
        : { ...this.state, ...updater };
    this.notifyListeners();
  }

  subscribe(listener) {
    this.listeners.push(listener);
    return () => {
      this.listeners = this.listeners.filter((l) => l !== listener);
    };
  }

  notifyListeners() {
    this.listeners.forEach((listener) => listener(this.state));
  }
}
