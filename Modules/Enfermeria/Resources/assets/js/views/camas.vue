<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <!-- <v-btn small icon color="primary" class="ml-3"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn> -->
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" md="6">
                    <div class="alert alert-info">
                        Para realizar acciones sobre la GESTIÓN DE CAMAS, hacer click en el siguiente BOTÓN.
                    </div>
                </v-col>
                <v-col cols="12" sm="6" md="2">
                    <GestionCama ref="GestionCama"/>
                    <v-btn dark @click="$refs.GestionCama.open()" :block="$vuetify.breakpoint.smAndDown" size="42" color="success" rounded title="Gestión de camas" v-if="$canItem('GestionCama', 'Consultar')">
                        <v-icon color="white">mdi-bed</v-icon>&nbsp;Gestión de CAMAS
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

import GestionCama from '@moduleCommon/components/GestionCama/GestionCama.vue';

export default {
    components: {
        GestionCama,
    },
    data() {
        return {
            camas: [],
            icon: 'mdi-bed',
            title: 'Gestión de Camas',
        }
    },

    // async mounted() {
    //     await this.getMeta()
    //     this.getCamas()

    // },

    computed: {
    },

    methods: {

    },
}
</script>

<style>

</style>
