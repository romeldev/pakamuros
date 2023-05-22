<template>
    <v-card elevation="0">
        <v-card-title>

        </v-card-title>
        <v-card-text>
            <c-simple-data-table :apiResource="apiResource" :headers="headers"
                ref="seleccionfiltersref">
                <template slot="actions" slot-scope="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
                                ACCIONES
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="$refs.frmRef.openForm({ action: 'edit', item: item })">
                                <v-list-item-title class="primary--text">
                                    <v-icon left x-small color="primary"> mdi-pencil </v-icon>
                                    EDITAR
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="print(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    GENERAR ORDEN
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </c-simple-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => ({
        apiResource: "/"
    })
}
</script>

<style>

</style>
