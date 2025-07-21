<template>
  <v-card class="elevation-0">
    <v-card-title>
      <v-icon left>mdi-group</v-icon>
      <b>{{ title }}</b>
      <v-btn small icon color="primary" class="ml-1" @click="clickCrud()">
        <v-icon>mdi-plus</v-icon>
      </v-btn>
    </v-card-title>
    <v-divider class="ma-0"></v-divider>
    <v-card-text>
        <v-row dense>
            <!--  campos para buscar por abreviatura o nombre -->
            <v-col cols="12" sm="12" md="6">
                <v-text-field dense outlined
                    label="Abreviatura" clearable
                    v-model="form.Abreviatura"
                    hide-details
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <v-col cols="12" sm="10" md="4">
                <v-text-field dense outlined
                    label="Nombre" clearable
                    v-model="form.Nombre"
                    hide-details
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
            </v-col>
            <v-col cols="12" class="mb-2 mt-2">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-pagination
                    disable-filtering
                    hide-default-footer
                    :loading="loading"
                    class="rounded elevation-2"        
                >
                <template v-slot:[`item.actions`]="{item, index}">
                    <v-menu offset-y>
                        <template v-slot:activator="{on, attrs}">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                
                            >
                            <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index)">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)">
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
            <v-col cols="12" sm="2" md="2" lg="2">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items = "[10, 25, 50, 100]"
                    label="Items por página"
                    hide-details="auto"
                    @change="getData()"
                >
                </v-select>
            </v-col>
            <v-col cols="12" sm="10" md="10" lg="10">
                <v-pagination
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
                ></v-pagination>
            </v-col>
        </v-row>        
    </v-card-text>
  </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-group',
            title: 'Agrupaciones de servicios',
            apiResource: '/common/agrupaciones',
            loading: false,
            headers: [
                {text: "ID", value: 'IdAgrupacion', width: 100, align: 'center' },
                { text: 'Abreviatura', value: 'Abreviatura', align: 'center' },
                { text: 'Nombre', value: 'Nombre', align: 'left' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            form: new Form({
                IdAgrupacion: null,
                Abreviatura: null,
                Nombre: null,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        };
    },

    mounted() {
        this.getData();
    },

    methods: {
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item })
        },

        async getData(resetPage = true) {
            if (resetPage) this.page = 1
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, { params })
                this.items = data.data
                this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({ action, item }) {
            if (action === 'create') {
                this.items.unshift(item)
            } else if (action === 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdAgrupacion === item.IdAgrupacion)
                this.items.splice(foundIndex, 1)
            } else if (action === 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdAgrupacion === item.IdAgrupacion);
                this.items.splice(foundIndex, 1, item);
            }
        },
    }
};
</script>

<style>

</style>