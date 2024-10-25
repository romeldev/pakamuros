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
                <v-col cols="6" sm="6" md="3">
                    <v-autocomplete label="Departamento" :items="meta.departamentosHospitalOptions" v-model="form.IdDepartamento"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-autocomplete label="Catálogo Servicio" :items="meta.servicioCatalogoOptions" v-model="form.IdServicioCatalogo"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col>
                <!-- <v-col cols="6" sm="6" md="3">
                    <v-autocomplete label="TipoServicio" :items="meta.tipoServicioOptions" v-model="form.IdTipoServicio"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col> -->
                <v-col cols="10" sm="10" md="3">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Descripción"
                        v-model="form.Nombre"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 ">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded">
                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-icon v-if="item.Estado" color="green" small>mdi-check-bold</v-icon>
                            <!--v-icon v-if="!item.Estado" color="red" small>mdi-close-thick</v-icon-->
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
                @input="getData()"></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: "mdi-store-cog-outline",
            title: "Servicios",
            loading: false,
            form: new Form({
                IdServicio: null,
                IdServicioCatalogo:null,
                IdTipoServicio: null,
                IdDepartamento:null,
                Nombre:null,
                BuscarPor: "NombreServicio",
                BuscarTexto: null,
            }),
            meta: {
                tipoServicioOptions: [],
                departamentosHospitalOptions:[],
                servicioCatalogoOptions:[],
            },
            loadingMeta: false,
            loadedMeta: false,

            headers: [
                { text: "ID", value: "IdServicio", width: 100, align: "center" },
                { text: "Descripción", value: "Nombre" },
                { text: "Servicio", value: "NombreServicio" },
                { text: "Departamento", value: "NombreDepartamento", align: "center" },
                { text: "Estado", value: "Estado", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            departamentos: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Descripción", value: "Nombre" },
                { text: "Servicio", value: "NombreServicio" },
                { text: "Departamento", value: "NombreDepartamento" },
            ],
        };
    },
    mounted() {

        this.getData();
        this.getDataDepartamentos();

        if (!this.loadedMeta) this.getMeta();
    },

    methods: {
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item })
        },

        async getData(resetPage = false) {
            if (resetPage) this.page = 1;
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                };
                const { data } = await this.form.get("/common/servicio", {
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
        async getDataDepartamentos() {

            try {
                this.loading = true;
                const params = {};
                const { data } = await this.form.get("/common/departamento", {
                    params,
                });
                this.departamentos = data.data;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },

        async getMeta() {

            try {
                this.loadingMeta = true;
                const params = { service: "getMetaFiltroServicioForm" };
                const { data } = await this.form.get("/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },


        test(item) {
            console.log(item);
        },
        updateItem({ action, item }) {

            if (action == 'edit') {
                const index = this.items.findIndex(x => x.IdServicio == item.IdServicio)
                this.items.splice(index, 1, item)
            } else if (action == 'delete') {
                const index = this.items.findIndex(x => x.IdServicio == item.IdServicio)
                this.items.splice(index, 1)
            } else {
                this.getData()
            }
        },

    },
}

</script>
