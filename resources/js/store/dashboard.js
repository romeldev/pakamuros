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
            _notifications.push(value);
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
