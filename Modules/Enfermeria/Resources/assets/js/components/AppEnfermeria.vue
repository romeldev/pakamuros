
<template>
    <v-card outlined flat
        class="mx-auto overflow-hidden"
        style="height: calc(100vh - 90px)"
    >
        <!-- <v-system-bar color="deep-purple darken-3"></v-system-bar> -->
        <v-app-bar
            color="enfermeria accent-0"
            dark
        >
            <v-app-bar-nav-icon @click.stop="drawer = !drawer" icon="mdi-magnify">
                <v-icon>mdi-apps</v-icon>
            </v-app-bar-nav-icon>

            <v-toolbar-title>ENFERMERIA</v-toolbar-title>

            <v-spacer></v-spacer>

            <!-- <v-btn icon>
                <v-icon>mdi-magnify</v-icon>
            </v-btn>

            <v-btn icon>
                <v-icon>mdi-filter</v-icon>
            </v-btn> -->

            <v-btn icon>
                <v-icon>mdi-dots-vertical</v-icon>
            </v-btn>
        </v-app-bar>

        <v-navigation-drawer
            v-model="drawer"
            absolute
            temporary
        >
        <v-list
            nav
            dense
        >
            <v-list-item-group
                v-model="group"
                active-class="enfermeria"
            >
                <v-list-item
                    v-for="(menu, key) in menus"
                    :key="key"
                    :to="{ name: menu.path }"
                    router
                    exact
                >
                    <v-list-item-icon>
                        <v-icon>{{ menu.icon }}</v-icon>
                    </v-list-item-icon>
                    <v-list-item-title>{{ menu.text }}</v-list-item-title>
                </v-list-item>
            </v-list-item-group>
        </v-list>
        </v-navigation-drawer>

        <v-card-text class="pa-0">
            <!-- The navigation drawer will appear from the bottom on smaller size screens. -->
            <router-view />
        </v-card-text>
    </v-card>
</template>

<script>
    export default {
        data: () => ({
            drawer: false,
            group: null,

            menus: [
                { text: 'SIGNOS VITALES', path: 'enfermeria.atencion.signos', icon: 'mdi-heart-pulse' },
                { text: 'EVOLUCION', path: 'enfermeria.atencion.evoluciones', icon: 'mdi-chart-line-variant' },
                // { text: 'BALANCE HIDRICO', path: 'externa.atencion.solicitudes', icon: 'mdi-water' },
                // { text: 'KARDEX', path: 'externa.atencion.interconsultas', icon: 'mdi-table' },
                { text: 'INSUMOS', path: 'enfermeria.atencion.insumos', icon: 'mdi-file-document-arrow-right-outline' },
                // { text: 'OTROS1', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
                // { text: 'OTROS2', path: 'externa.atencion.interconsultas', icon: 'mdi-cube' },
            ],
        }),

        watch: {
            group () {
                this.drawer = false
            },
        },
    }
</script>

<style>

</style>
