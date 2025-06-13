let confirmDialogRef = null;

export default {
  install(Vue) {
    Vue.prototype.$registerConfirmDialog = function (ref) {
      confirmDialogRef = ref;
    };

    Vue.prototype.$getConfirmDialog = function () {
      return confirmDialogRef;
    };
  }
};
