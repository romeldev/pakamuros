<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="primary" small rounded @click="clickCrud()">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="pt-3">
                <v-col class="flex" md="3">
                    <v-autocomplete label="Departamento" :items="meta.departamentosHospitalOptions" v-model="form.IdDepartamento"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col>
                <v-col class="flex" md="3">
                    <v-autocomplete label="Catálogo Servicio" :items="meta.servicioCatalogoOptions" v-model="form.IdServicioCatalogo"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col>
                <v-col class="flex" md="3">
                    <v-autocomplete label="TipoServicio" :items="meta.tipoServicioOptions" v-model="form.IdTipoServicio"
                        hide-details dense outlined clearable @change="getData()"></v-autocomplete>
                </v-col>
                <v-col class="flex" md="3">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Nombre"
                        v-model="form.Nombre"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                
            </v-row>

            <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0">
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
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>

            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData()"></v-pagination>
        </v-card-actions>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: "mdi-store-cog-outline",
            title: "Gestión de Servicios",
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
                { text: "Codigo", value: "IdServicio" },
                { text: "Denominación", value: "Nombre" },
                { text: "Servicio", value: "NombreServicio" },
                { text: "Departamento", value: "NombreDepartamento" },
                { text: "Estado", value: "Estado" },
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            departamentos: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Denominación", value: "Nombre" },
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