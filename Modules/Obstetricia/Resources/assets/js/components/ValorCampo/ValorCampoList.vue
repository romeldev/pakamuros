<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>{{ title }}
            <v-btn icon color="primary" small class="ml-1" @click="clickCrud()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- <v-col cols="12" sm="4" md="3">
                    <v-text-field dense outlined
                        label="Código" clearable
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col> -->
                <v-col cols="10" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col class="mt-2 mb-2" cols="12">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" density="compact" class="elevation-2 rounded">
                        <template v-slot:[`item.Valor`]="{ item }">
                            {{ mostrarValor(item.Valor) }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="[257, 259, 261, 263].includes(item.IdValorCampo) || item.IdValorCampo > 344">
                                        <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="item.IdValorCampo > 344">
                                        <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                        </template>

                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                    hide-details="auto" @change="getData()"></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination v-model="page" :length="pageCount" total-visible="7"
                        @input="getData(false)">
                    </v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-numeric",
            title: "VALOR CAMPO ESCALA",
            loading: false,
            form: new Form({
                // Codigo: null,
                Descripcion: null,
            }),


            headers: [
                { text: "ID", value: "IdValorCampo", width: 60, align: "center" },
                { text: "Descripción", value: "Descripcion"},
                { text: "Valor", value: "Valor", align: "center", width: 60},
                { text: "Nombre Campo", value: "nombreCampo", align: "center" },
                { text: "Nombre Escala", value: "nombreEscala", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 100,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
        this.getData();
    },
    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },
        mostrarValor(valor) {
            if (Number(valor) % 1 === 0) {
                return valor; // Si es un entero, lo muestra sin decimales
            }
            return Number(valor).toFixed(1); // Si es decimal, lo muestra con 2 decimales
        },
        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true;
                this.form.clear();
                const params = {
                ...this.form.data(),
                page: this.page,
                itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/enfermeria/valorcampo", {
                params,
                });
                this.items = data.data;
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='edit'){
                const index = this.items.findIndex(x => x.IdValorCampo==item.IdValorCampo)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdValorCampo==item.IdValorCampo)
                this.items.splice(index, 1)
            }
        },

    },
}

</script>
<style scoped>
</style>
