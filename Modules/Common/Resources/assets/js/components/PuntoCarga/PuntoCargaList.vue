<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <v-row dense>
                <!-- <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        label="ID"
                        placeholder="ID"
                        v-model="form.IdPuntoCarga"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col> -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete  dense outlined
                        clearable
                        :items="meta.upsOptions"
                        type="search"
                        label="Ups"
                        v-model="form.IdUPS"
                        hide-details
                        @change="getData()"
                    ></v-autocomplete >
                </v-col>
                <v-col cols="10" sm="10" md="3">
                    <v-autocomplete dense outlined
                        label="Consultorio"
                        clearable
                        :items="meta.servicioOptions"
                        v-model="form.idServicio"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-n5">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded">

                        <template v-slot:[`item.GeneraOrdenMedica`]="{ item }">
                            <v-icon small color="green" v-if="item.GeneraOrdenMedica">mdi-check-bold</v-icon>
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
                                    <v-list-item @click="clickCrud('edit', item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)">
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
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>

        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-package-up",
            title: "Punto de Carga",
            loading: false,
            form: new Form({
                IdPuntoCarga: null,
                Descripcion: null,
                IdUPS: null,
                idServicio: null,
            }),
            meta: {
                servicioOptions: [],
                upsOptions:[],
            },

            headers: [
                { text: "ID", value: "IdPuntoCarga", align: "center" },
                { text: "Descripción", value: "Descripcion" },
                { text: "Tipo", value: "TipoPunto", align: "center" },
                { text: "UPS", value: "ups.Denominacion", align: "center" },
                { text: "Servicio", value: "servicio.Nombre", align: "center" },
                { text: "Orden Médica", value: "GeneraOrdenMedica" , width: 120, align: "center"},
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Departamento", value: "NombreDepartamento" },
                { text: "Ups", value: "NombreUps" },
            ],
        };
    },
    mounted() {
        this.getData();
        this.getMeta();
    },
    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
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
                const { data } = await this.form.get("/common/punto-carga", {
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
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPuntoCarga==item.IdPuntoCarga)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdPuntoCarga==item.IdPuntoCarga)
                this.items.splice(index, 1)
            }else{
                this.getData()
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaPuntoCargaList"};
                const { data } = await this.form.get("/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
    },
}

</script>
<style scoped>
</style>
