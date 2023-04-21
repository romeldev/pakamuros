
<template>
    <v-card
        class="mx-auto overflow-hidden"
        style="height: calc(100vh - 90px)"
    >
        <!-- <v-system-bar color="deep-purple darken-3"></v-system-bar> -->
        <v-app-bar
            color="deep-purple accent-4"
            dark
        >
            <v-app-bar-nav-icon @click.stop="drawer = !drawer" icon="mdi-magnify">
                <v-icon>mdi-apps</v-icon>
            </v-app-bar-nav-icon>

            <v-toolbar-title>ENFERMERIA</v-toolbar-title>

            <v-spacer></v-spacer>

            <v-btn icon>
                <v-icon>mdi-magnify</v-icon>
            </v-btn>

            <v-btn icon>
                <v-icon>mdi-filter</v-icon>
            </v-btn>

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
                active-class="deep-purple--text text--accent-4"
            >
                <v-list-item
                    v-for="(menu, key) in menus"
                    :key="key"
                >
                    <v-list-item-icon>
                        <v-icon>{{ menu.icon }}</v-icon>
                    </v-list-item-icon>
                    <v-list-item-title>{{ menu.text }}</v-list-item-title>
                </v-list-item>
            </v-list-item-group>
        </v-list>
        </v-navigation-drawer>

        <v-card-text>
            The navigation drawer will appear from the bottom on smaller size screens.
        </v-card-text>
    </v-card>
</template>

<script>
    export default {
        data: () => ({
            drawer: false,
            group: null,

            menus: [
                { text: 'FILIACIÓN', path: 'externa.atencion.filiacion', icon: 'mdi-information-outline' },
                { text: 'RECETAS', path: 'externa.atencion.recetas', icon: 'mdi-pill' },
                { text: 'SOLICITUDES', path: 'externa.atencion.solicitudes', icon: 'mdi-ab-testing' },
                { text: 'INTERCONSULTAS', path: 'externa.atencion.interconsultas', icon: 'mdi-handshake' },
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