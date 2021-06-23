export const unauthorizedRoute = {
    path: "/spa",
    name: "homeUnauthorized",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/unauthorized",
            name: "unauthorized",
            component: require('../views/401.vue').default,
        },
    ]
};
