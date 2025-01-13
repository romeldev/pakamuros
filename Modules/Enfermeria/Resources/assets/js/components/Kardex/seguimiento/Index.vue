<template>
    <v-row dense>
        <v-col v-show="drawer" cols="3">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>mdi-chart-line-variant</v-icon>
                    <span>SEGUIMIENTOS</span>
                    <v-spacer></v-spacer>
                    <v-btn rounded class="ml-3 info" x-small
                        @click="$refs.ResourceForm.open('create', { IdKardex: data.IdKardex })" :disabled="readMode">
                        <v-icon small left>mdi-plus</v-icon> NUEVO
                    </v-btn>
                    <ResourceForm ref="ResourceForm" @submited="updateItem($event)" />
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-list dense class="pa-0">
                    <v-list-item-group active-class="primary lighten-4" v-for="(seguimiento, i) in items" :key="i">
                        <v-card :key="`card-${seguimiento.IdSeguimiento}`" tile flat>
                            <v-list-item :key="seguimiento.IdSeguimiento" router exact
                                :to="{ name: `enfermeria.kardex.seguimiento.${buttonName || 'soluciones'}`, params: { IdSeguimiento: seguimiento.IdSeguimiento } }"
                                style="text-decoration: none;">
                                <v-list-item-action>
                                    <CDataActionsDial @click="$refs.ResourceForm.open($event, seguimiento)"
                                        :permissions="permission" direction="right" :hiddeEdit="readMode">
                                    </CDataActionsDial>
                                    <!-- <v-speed-dial v-model="seguimiento.fab" transition="slide-x-transition"
                                        direction="right">
                                        <template v-slot:activator>
                                            <v-btn v-model="seguimiento.fab" color="primary" fab x-small text
                                                title="Acciones"
                                                :disabled="readMode || !isNull(seguimiento.FechaCierre)">
                                                <v-icon>
                                                    {{ seguimiento.fab ? 'mdi-close' : 'mdi-cog' }}
                                                </v-icon>
                                            </v-btn>
                                        </template>
<v-tooltip bottom>
    <template v-slot:activator="{ on, attrs }">
                                                <v-btn v-bind="attrs" v-on="on" fab x-small color="success"
                                                    :disabled="readMode || !isNull(seguimiento.FechaCierre)"
                                                    @click="$refs.ResourceForm.open('edit', seguimiento)">
                                                    <v-icon>mdi-pencil</v-icon>
                                                </v-btn>
                                            </template>
    <span>EDITAR</span>
</v-tooltip>
<v-tooltip bottom>
    <template v-slot:activator="{ on, attrs }">
                                                <v-btn v-bind="attrs" v-on="on" fab x-small color="error"
                                                    :disabled="readMode || !isNull(seguimiento.FechaCierre)"
                                                    @click="$refs.ResourceForm.open('delete', seguimiento)">
                                                    <v-icon>mdi-lock-outline</v-icon>
                                                </v-btn>
                                            </template>
    <span>ANULAR</span>
</v-tooltip>
</v-speed-dial> -->
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn v-bind="attrs" v-on="on" icon x-small
                                                :color="!!isNull(seguimiento.FechaCierre) ? 'success' : 'error'">
                                                <v-icon left>{{ !!isNull(seguimiento.FechaCierre) ?
                                                    'mdi-lock-open-variant-outline' : 'mdi-lock-outline' }}
                                                </v-icon>
                                            </v-btn>
                                        </template>
                                        <span>
                                            {{ !!isNull(seguimiento.FechaCierre) ? 'ABIERTO' : 'CERRADO' }}
                                        </span>
                                    </v-tooltip>
                                </v-list-item-action>
                                <v-list-item-content>
                                    <v-list-item-title class="d-flex">
                                        F.APERTURA: {{ seguimiento.FechaApertura | moment('DD/MM/YYYY HH:mm') }}
                                        <v-spacer></v-spacer>
                                    </v-list-item-title>
                                    <v-list-item-title class="d-flex" v-if="!isNull(seguimiento.FechaCierre)">
                                        F.CIERRE: {{ seguimiento.FechaCierre | moment('DD/MM/YYYY HH:mm') }}
                                        <v-spacer></v-spacer>
                                    </v-list-item-title>
                                    <v-list-item-subtitle class="text--primary">
                                        ID: {{ seguimiento.IdSeguimiento }}
                                    </v-list-item-subtitle>
                                    <v-list-item-subtitle>
                                        DIETA: {{ seguimiento.Dieta }}
                                    </v-list-item-subtitle>
                                </v-list-item-content>
                                <!-- <v-list-item-action>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn v-bind="attrs" v-on="on" icon x-small
                                                :color="isNull(seguimiento.FechaCierre) ? 'success' : 'error'">
                                                <v-icon>{{ isNull(seguimiento.FechaCierre) ?
                                                    'mdi-lock-open-variant-outline' : 'mdi-lock-outline' }}
                                                </v-icon>
                                            </v-btn>
                                        </template>
                                        <span>
                                            {{ isNull(seguimiento.FechaCierre) ? 'ABIERTO' : 'CERRADO' }}
                                        </span>
                                    </v-tooltip>
                                </v-list-item-action> -->
                            </v-list-item>
                        </v-card>
                        <v-divider :key="`div2-${seguimiento.IdEvolucion}`" class="ma-0"></v-divider>
                    </v-list-item-group>
                </v-list>
            </v-card>
        </v-col>
        <v-col :cols="drawer ? 9 : 12">
            <v-row dense>
                <v-col cols="12">
                    <v-btn fab small style="top: 0.7rem" elevation="0" left absolute @click="drawer = !drawer">
                        <v-icon v-if="drawer">mdi-menu-open</v-icon>
                        <v-icon v-else>mdi-menu-close</v-icon>
                    </v-btn>
                    <v-bottom-navigation dense v-model="btnNav" color="primary">
                        <template v-for="(menu, key ) in menus">
                            <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`" :disabled="disabled"
                                @click="navigateTo(menu.name)">
                                <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.title }}</span>
                                <v-icon>{{ menu.icon }}</v-icon>
                            </v-btn>

                            <v-tooltip :key="`tooltop-${key}`" bottom v-else :disabled="disabled">
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn v-bind="attrs" v-on="on" @click="navigateTo(menu.name)">
                                        <v-icon>{{ menu.icon }}</v-icon>
                                    </v-btn>
                                </template>
                                <span>{{ menu.title }}</span>
                            </v-tooltip>
                        </template>
                    </v-bottom-navigation>
                </v-col>
                <v-col cols="12">
                    <router-view />
                </v-col>
            </v-row>
        </v-col>
    </v-row>
</template>

<script>

import ResourceForm from './SeguimientoForm.vue'
import ResourceList from './SeguimientoList.vue'
import { mapState, mapActions } from "vuex";

export default {
    props: {
        readMode: { type: Boolean, default: false },
    },
    data: () => ({
        fab: false,
        drawer: true,
        permission: "KardexSeguimiento",
        selectedGroups: null,
        btnNav: null,
        menus: [
            { title: 'Soluciones', name: 'soluciones', icon: 'mdi-medication-outline' },
            { title: 'Medicamentos', name: 'medicamentos', icon: 'mdi-pill' },
            { title: 'Solicitudes', name: 'solicitudes', icon: 'mdi-ab-testing' },
            { title: 'Interconsultas', name: 'interconsultas', icon: 'mdi-handshake' },
            { title: 'Intervenciones', name: 'intervenciones', icon: 'mdi-account-injury' },
            // { title: 'Procedimientos', name: 'procedimientos', icon: 'mdi-hammer-screwdriver' },
            // { title: 'Prescripcion', name: 'prescripcion', icon: 'mdi-prescription' },
        ],
    }),

    components: {
        ResourceForm,
        ResourceList,
    },
    computed: {
        buttonName() {
            return this.menus[this.btnNav]?.name || null
        },
        ...mapState({
            data: state => state.enfermeria.kardex.form || {}
        }),
        items() {
            return this.data.Seguimientos
        },
        disabled() {
            return this.$route.params.IdSeguimiento == 0;
        }
    },
    mounted() {
        const menuIndex = this.menus.findIndex((menu) => `enfermeria.kardex.seguimiento.${menu.name}` === this.$router.currentRoute.name)
        this.btnNav = menuIndex || 0

    },
    methods: {
        updateItem({ action, item }) {
            const index = this.data.Seguimientos.findIndex((i) => i.IdSeguimiento == item.IdSeguimiento)
            if (action == 'create') {
                this.data.Seguimientos.unshift(item)
            } else if (action == 'edit') {
                this.data.Seguimientos[index] = item
            } else if (action == 'delete') {
                this.data.Seguimientos.splice(index, 1)
            }
        },
        navigateTo(path) {
            path = `enfermeria.kardex.seguimiento.${path}`
            const currentRoute = this.$router.currentRoute
            if (currentRoute.name !== path) {
                this.$router.replace({ name: path })
            }
        },

    }
}
</script>
