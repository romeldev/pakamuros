export const notification = {
    state: {
        notifications: "[]",
        display: true,
        dispatchEvent: null,
    },
    getters: {
        GET_NOTIFICATIONS: (state) => {
            return JSON.parse(state.notifications);
        },
        GET_DISPLAY: (state) => {
            return state.display;
        },
        GET_DISPATCH_EVENT: (state) => {
            return state.dispatchEvent;
        },
    },
    actions: {
        CLEAR_NOTIFICATIONS({ commit }) {
            commit("SET_NOTIFICATIONS", []);
        },
        DISPATCH_EVENT({ commit, dispatch }, value) {
            commit("SET_DISPATCH_EVENT", value);
            commit("SET_REMOVE_NOTIFICATION", value);
        },
        ADD_NOTIFICATION({ commit }, value) {
            commit("SET_ADD_NOTIFICATION", value);
        },
        PROCESS_MESSAGE({ dispatch }, message) {
            if (typeof message === 'object') {
                if (message.hasOwnProperty('response') && message.response.hasOwnProperty('data')
                    && message.response.data.hasOwnProperty('message')) {
                    return message.response.data.message;
                }
                if (message.hasOwnProperty('response') && message.response.hasOwnProperty('data')) {
                    return message.response.data;
                }
                if (message.hasOwnProperty('message')) {
                    return message.message;
                }
                if (message.hasOwnProperty('error')) {
                    return message.error;
                }
            }
            return message;
        },
        SWAL_MESSAGE({ commit }, { message, title = "Advertencia!", icon = "warning" }) {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
        TOASTR_MESSAGE({ }, { message, icon = "info" }) {
            Toastr.options = {
                "positionClass": "toast-top-right",
            };

            switch (icon) {
                case "error": Toastr.error(message); break;
                case "success": Toastr.success(message); break;
                case "warning": Toastr.warning(message); break;
                case "info": Toastr.info(message); break;
            }
        },
        SHOW_CONFIRM({ commit }, { title, message, callback, icon = 'warning', fallback = () => { } }) {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                showCancelButton: true,
                confirmButtonText: "Si, continuar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                } else {
                    fallback();
                }
            });
        },
        SHOW_SUCCESS: async ({ dispatch }, message) => {
            message = await dispatch("PROCESS_MESSAGE", message);
            dispatch("TOASTR_MESSAGE", {
                message: message,
            });
        },
        SHOW_ERROR: async ({ dispatch }, message) => {
            message = await dispatch("PROCESS_MESSAGE", message);
            dispatch("TOASTR_MESSAGE", {
                message: message,
                icon: "error",
            });
        },
        SHOW_WARNING: async ({ dispatch }, message) => {
            message = await dispatch("PROCESS_MESSAGE", message);
            dispatch("TOASTR_MESSAGE", {
                message: message,
                icon: "warning",
            });
        },
        DIALOG_CONFIRM(_, payload) {
            const dialog = Vue.prototype.$getConfirmDialog?.();
            if (dialog && typeof dialog.show === 'function') {
                dialog.show(payload);
            } else {
                console.warn("ConfirmDialog no está disponible");
            }
        },

    },
    mutations: {
        SET_NOTIFICATIONS(state, value) {
            state.notifications = JSON.stringify(value);
        },
        SET_ADD_NOTIFICATION(state, value) {
            let _notifications = JSON.parse(state.notifications);
            let foundIndex = null;
            let _items = [];
            foundIndex = _notifications.findIndex(
                (x) => x.key === value.key
            );
            if (foundIndex >= 0) {
                _notifications.forEach((element) => {
                    if (element.key === value.key) {
                        _items.push(value);
                    } else {
                        _items.push(element);
                    }
                });
                _notifications = _items;
            } else {
                _notifications.unshift(value);
            }

            state.notifications = JSON.stringify(_notifications);
        },
        SET_DISPLAY(state, value) {
            state.display = value;
        },
        SET_DISPATCH_EVENT(state, value) {
            state.dispatchEvent = value;
        },
        SET_REMOVE_NOTIFICATION(state, value) {
            let foundIndex = -1;
            let _notifications = JSON.parse(state.notifications);
            foundIndex = _notifications.findIndex(
                (x) => x.key === value.key
            );
            if (foundIndex >= 0) {
                _notifications.splice(foundIndex, 1);
                state.notifications = JSON.stringify(_notifications);
            }
        },
    }
    /*this.$store.dispatch("ADD_NOTIFICATION", {
                key: "OrdenesPendientes",
                class: "ordenes-pendientes text--white",
                message: `${_cant} ordenes sin completar en los ultimos 7 dias`,
              });*/
}
