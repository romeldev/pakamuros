<template>
    <v-navigation-drawer
        v-model="drawerLeft"
        :mini-variant="miniVariant"
        :clipped="clipped"
        fixed
        app
    >
        <v-list>
            <v-list-group
                v-for="(grupo, i) in grupos"
                :key="i"
                :value="false"
                :prepend-icon="grupo.icon"
                :no-action="noAction"
                v-if="barGroup(grupo.clave)"
            >
                <template v-slot:activator>
                    <v-list-item-content>
                        <v-list-item-title>
                            <div class="text-wrap" style="width: 6rem">
                                {{ grupo.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </template>

                <v-list-item
                    v-for="(item, j) in grupo.items"
                    :key="j"
                    :to="item.to"
                    router
                    exact
                    v-if="barItem(item.clave)"
                    class="ml-3"
                >
                    <v-list-item-action>
                        <v-icon>{{ item.icon }}</v-icon>
                    </v-list-item-action>
                    <v-list-item-content>
                        <v-list-item-title>
                            <div class="text-wrap" style="width: 6rem">
                                {{ item.title }}
                            </div>
                        </v-list-item-title>
                    </v-list-item-content>
                </v-list-item>
            </v-list-group>
        </v-list>
    </v-navigation-drawer>
</template>

<script>
export default {
    props: ["drawer", "miniVariant", "clipped", "noAction"],
    data: () => ({
        grupos: [
            {
                icon: "mdi-flask",
                clave: "LA",
                title: "Laboratorio",
                items: [
                    {
                        icon: "mdi-clipboard-edit-outline",
                        title: "Ordenes",
                        to: {name: "laboratorio.orden.index"},
                        clave: "OrdenesPatologia",
                    },
                    /* {
                                    icon: "mdi-clipboard-edit-outline",
                                    title: "Reportes",
                                    to: { name: "laboratorio.orden.reportes" },
                                    clave: "specialItem",
                                  },*/
                    {
                        icon: "mdi-account-outline",
                        title: "Personal",
                        to: {name: "personal-index"},
                        clave: "restringido",
                    },
                    {
                        icon: "mdi-notebook-outline",
                        title: "Plantillas",
                        to: {name: "examen-plantillas"},
                        clave: "LabPlantillas",
                    },
                    {
                        icon: "mdi-test-tube",
                        title: "Pruebas",
                        to: {name: "items-plantilla"},
                        clave: "LabPlantillas",
                    },
                ],
            },
            {
                icon: "mdi-cash-register",
                clave: "CA",
                title: "Caja",
                items: [
                    {
                        icon: "mdi-cash",
                        title: "Nota de crédito",
                        to: {name: "caja-notacredito"},
                        clave: "NotaCredito",
                    },
                    {
                        icon: "mdi-file-pdf",
                        title: "Reporte caja diario",
                        to: {name: "caja-reporte"},
                        clave: "GestionCaja",
                    },
                ],
            },
            {
                icon: "mdi-shield-account-outline",
                clave: "SI",
                title: "Gestion de seguros SIS",
                items: [
                    {
                        icon: "mdi-file-pdf",
                        title: "Mantenimiento asegurado",
                        to: {name: "mantenimiento-asegurado"},
                        clave: "Fua",
                    },
                ],
            },
            {
                icon: "mdi-charity",
                clave: "CQ",
                title: "Centro Quirurgico",
                items: [
                    {
                        icon: "mdi-clipboard-edit-outline",
                        title: "Orden Pre-Operatoria",
                        to: {name: "CQ-solicitud-sala-operaciones"},
                        clave: "CQSalas",
                    },
                    {
                        icon: "mdi-clipboard-check-outline",
                        title: "Admision de Orden Operatoria",
                        to: "/spa/personal",
                        clave: "CPO",
                    },
                    {
                        icon: "mdi-hand-saw",
                        title: "Módulo Quirúrgico",
                        to: "/spa/examen-plantillas",
                        clave: "PO",
                    },
                    {
                        icon: "mdi-medical-bag",
                        title: "Dirección Medica",
                        to: "/spa/items-plantilla",
                        clave: "DireccionM",
                    },
                    {
                        icon: "mdi-clipboard-list-outline",
                        title: "Programación de Salas",
                        to: "/spa/items-plantilla",
                        clave: "PCM",
                    },
                    {
                        icon: "mdi-knife",
                        title: "Sala de Operaciones",
                        to: "/spa/items-plantilla",
                        clave: "SalaOp",
                    },
                    {
                        icon: "mdi-doctor",
                        title: "Asignación de Anestesiologos",
                        to: "/spa/items-plantilla",
                        clave: "SalaOp",
                    },
                ],
            },
            {
                icon: "mdi-hospital-box-outline",
                clave: "OX",
                title: "Oxígeno",
                items: [
                    {
                        icon: "mdi-clipboard-edit-outline",
                        title: "Bienes contenedores",
                        to: {name: "gestion-contenedor"},
                        clave: "OXBC",
                    },
                    {
                        icon: "mdi-transfer",
                        title: "Trasiego",
                        to: {name: "trasiego"},
                        clave: "OXTR",
                    },
                    {
                        icon: "mdi-water-minus",
                        title: "Registro de consumo",
                        to: {name: "registro-consumo"},
                        clave: "OXCO",
                    },
                    {
                        icon: "mdi-water-plus",
                        title: "Registro de ingresos",
                        to: {name: "registro-ingreso"},
                        clave: "OXIN",
                    },
                    {
                        icon: "mdi-shape-circle-plus",
                        title: "Producción",
                        to: {name: "produccion"},
                        clave: "OXPR",
                    },
                    {
                        icon: "mdi-file-pdf",
                        title: "Reportes",
                        to: {name: "reportes"},
                        clave: "OXRE",
                    },
                ],
            },

            {
                icon: "mdi-progress-wrench",
                clave: "SG",
                title: "Mantenimiento",
                items: [
                    {
                        icon: "mdi-account-settings",
                        title: "Usuarios y Roles",
                        to: {name: "mantenimiento-usuarios"},
                        clave: "Empleado",
                    },
                    {
                        icon: "mdi-file-table-outline",
                        title: "Catalogo Servicios",
                        to: {name: "mantenimiento-facturacion-catalogo-servicios"},
                        clave: "FacturacionCatalogoServicios",
                    },
                ],
            },

            {
                icon: "mdi-tools",
                clave: "FC",
                title: "Ajustes SGP",
                items: [
                    {
                        icon: "mdi-database-import",
                        title: "Migración tarifario",
                        to: {name: "migracion-tarifario"},
                        clave: "FacturacionCatalogoServicios",
                    },
                ],
            },
        ],
    }),
    computed: {
        drawerLeft: {
            get() {
                return this.drawer;
            },
            set(val) {
                this.$emit("update:drawer", val);
            },
        },
    },
    created() {
        let itemMenu =             {
                icon: "mdi-cash-register",
                clave: "KX",
                title: "Consulta Externa",
                items: [
                    {
                        icon: "mdi-account-tie-outline",
                        title: "Atenciones médicas",
                        to: {name: "atencion_medica"},
                        clave: "AtencionesCE",
                    },
                ],
            };
        this.grupos.push(itemMenu);
    }
};
</script>

<style>
</style>
