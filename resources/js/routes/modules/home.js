export default [
    {
        path: "/spa",
        name: "home.logs",
        component: require('../../views/home/Index.vue').default,
    },
    {
        path: "/spa/example",
        name: "example",
        component: () => import("../../views/Example.vue"),
    },
];
