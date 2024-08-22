<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0">
                <template>
                    <v-col cols="4">
                        <v-list>
                            <v-list-group
                                v-for="item in items"
                                :key="item.title"
                                v-model="item.active"
                                :prepend-icon="item.action"
                                no-action
                            >
                                <template v-slot:activator>
                                    <v-list-item-content>
                                        <v-list-item-title v-text="item.title"></v-list-item-title>
                                    </v-list-item-content>
                                </template>

                                <v-list-item
                                    v-for="child in item.items"
                                    :key="child.title"
                                    link
                                >
                                    <v-list-item-content>
                                        <v-list-item-title v-text="child.title"></v-list-item-title>
                                    </v-list-item-content>
                                </v-list-item>
                            </v-list-group>
                        </v-list>
                    </v-col>
                </template>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        evoluciones: { type: Array, default: () => [] },
        IdEvolucion: { type: Number },
    },

    data() {

        return {
            dialog: false,

            items: [
                {
                    action: 'mdi-hospital-building',
                    items: [{ title: 'List Item',active: false }],
                    title: 'Establecimiento 01',
                },
                {
                    action: 'mdi-hospital-building',
                    active: true,
                    items: [
                        { title: 'Breakfast & brunch',active: false },
                        { title: 'New American' },
                        { title: 'Sushi' },
                    ],
                    title: 'Establecimiento 02',
                },
                {
                    action: 'mdi-hospital-building',
                    items: [{ title: 'List Item', active: false }],
                    title: 'Establecimiento 03',
                },
                {
                    action: 'mdi-hospital-building',
                    items: [{ title: 'List Item', active: false }],
                    title: 'Establecimiento 04',
                },
                {
                    action: 'mdi-hospital-building',
                    items: [{ title: 'List Item', active: false }],
                    title: 'Establecimiento 05',
                },
                {
                    action: 'mdi-hospital-building',
                    items: [{ title: 'List Item', active: false }],
                    title: 'Establecimiento 06',
                },
            ],
        }

    },

    methods: {

        open() {
            this.dialog = true
        },

        setActiveItem(group, item) {
            // Desactivar todos los items primero
            group.items.forEach((child) => (child.active = false));

            // Activar el item seleccionado
            item.active = true;

            // Asegurarse de que el grupo está activo
            group.active = true;
        },

    }
}
</script>

<style scoped>
    .theme--light.v-expansion-panels .v-expansion-panel {
        background-color: transparent !important;
    }

    .v-expansion-panel-content__wrap {
        padding: 0 !important;
    }
</style>
