export const dashboard = {
    state: {
        notifications: "[]",
        display: true,
    },
    getters: {
        GET_NOTIFICATIONS: (state) => {
            return JSON.parse(state.notifications);
        },
        GET_DISPLAY: (state) => {
            return state.display;
        },
    },
    actions: {},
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
        CLEAR_NOTIFICATIONS(state) {
            state.notifications = "[]";
        },
        SET_DISPLAY(state, value) {
            state.display = value;
        },
    }
}
