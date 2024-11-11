<template>
    <v-card flat>
        <v-card-subtitle :class="classes" dark>
            <slot name="header">
                <v-row no-gutters>
                    <template v-if="$vuetify.breakpoint.xsOnly">
                        <v-col cols="12" class="d-flex">
                            <span class="d-flex">
                                <v-btn icon @click="$emit('click:exit')" title="SALIR" small dark>
                                    <v-icon>mdi-arrow-left-bold</v-icon>
                                </v-btn>
                                <v-chip class="mr-2" color="white" label title="cuenta" small>
                                    <v-icon left style="font-size: 20px;">
                                        mdi-file-account
                                    </v-icon>
                                    <strong>{{ atencion.IdCuenta }}</strong>
                                </v-chip>
                            </span>
                            <!--
                            <span class="pt-1">
                                <b>{{ menu.text }}</b>
                            </span> -->
                            <v-spacer />

                            <v-btn icon dark v-for="(menu, key) in menus" :key="key" :to="{ name: menu.path }" router
                                :title="menu.text">
                                <v-icon>{{ menu.icon }}</v-icon>
                            </v-btn>
                        </v-col>
                        <v-col cols="12">
                            <PanelInfoLine :atencion="atencion" :paciente="paciente" />
                        </v-col>
                    </template>
                    <template v-else>
                        <v-col cols="12" class="d-flex">
                            <span class="d-flex">
                                <v-btn icon @click="$emit('click:exit')" title="SALIR" small dark>
                                    <v-icon>mdi-arrow-left-bold</v-icon>
                                </v-btn>
                                <v-chip class="mr-3" color="white" label title="cuenta" small>
                                    <v-icon left style="font-size: 20px;">
                                        mdi-file-account
                                    </v-icon>
                                    <strong>{{ atencion.IdCuenta }}</strong>
                                </v-chip>
                                <PanelInfoLine :atencion="atencion" :paciente="paciente" />
                            </span>
                            <!--
                            <span class="pt-1">
                                <b>{{ menu.text }}</b>
                            </span> -->
                            <v-spacer />

                            <v-btn icon dark v-for="(menu, key) in menus" :key="key" :to="{ name: menu.path }" router
                                :title="menu.text">
                                <v-icon>{{ menu.icon }}</v-icon>
                            </v-btn>
                            </v-col>
                    </template>
                </v-row>
            </slot>
        </v-card-subtitle>
        <v-card-text class="pt-3">
            <slot name="body">
                <router-view />
            </slot>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        menus: { type: Array, required: true },
        atencion: { type: Object, required: true },
        paciente: { type: Object, required: true },
        classes: { type: String, default: 'primary white--text' },
    },
    data() {
        return {
            drawer: false,
            group: null,
        }
    },

    methods: {

    },

    computed: {
        menu() {
            return this.menus.find(x => x.path == this.$route.name) || {}
        },
    },
    watch: {
        group() {
            this.drawer = false
        },
    },
}
</script>

<style>
.max-heigth {
    height: calc(100vh - 80px);
}

.max-heigth-scroll {
    height: calc(100vh - 80px - 64px - 50px);
    overflow-y: scroll;
}
</style>
