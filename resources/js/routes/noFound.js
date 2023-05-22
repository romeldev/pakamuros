export const noFound = {
    path: "/spa/*",
    name: "homeNoFound",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/*",
            name: "noFound",
            component: require('../views/404.vue').default,
        },
    ]
};
