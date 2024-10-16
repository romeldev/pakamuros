<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
                <v-btn rounded class="ml-3 info" x-small @click="clickCrud('create', null)" v-if="!readonly">
                    <v-icon small left>mdi-plus</v-icon> NUEVO
                </v-btn>

        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <v-data-table dense :headers="headers" :items="items" disable-sort disable-filtering disable-pagination
                hide-default-footer :loading="loading">
                <template v-slot:[`item.Codigo`]="{ item }">
                    <v-chip x-small class="success" oulined>{{ item.Codigo }}</v-chip>
                </template>
                <template v-slot:[`item.CodigoSis`]="{ item }">
                    <v-chip x-small class="info" oulined>{{ item.CodigoSis }}</v-chip>
                </template>
                <template v-slot:[`item.actions`]="{ index }">
                    <v-btn icon small v-if="!readonly" @click="onDelete(index)">
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean, default: false },
    },
    data: () => ({
        icon: 'mdi-medication-outline',
        title: 'SOLUCIONES',
        headers: [
            { text: 'Código', value: 'Codigo', align: 'start' },
            { text: 'Código SIS', value: 'CodigoSis', align: 'start' },
            { text: 'Acciones', value: 'actions', align: 'center' },
        ],
        items: [],
        loading: false,
    }),
    methods:{
        clickCrud(action, item){
            this.$emit('clickCrud', action, item);
        },
        onDelete(index){
            this.$emit('onDelete', index);
        }
    }

}
</script>

<style></style>
