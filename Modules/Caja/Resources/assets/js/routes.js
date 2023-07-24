export default [
    {
        path: "/spa/caja/gestion",
        name: "caja.gestion",
        component: require('./views/gestion/Index').default,
        props: { clave: "GestionCaja" },
    },
    {
        path: "/spa/caja/comprobante/detalle",
        name: "caja.comprobante.detalle",
        component: require('./views/RptComprobanteDetalleView').default,
    },
];
