<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="susalud" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('SuAseguradora', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="10" sm="6" md="4">
                    <v-select field dense outlined
                        :items="searchByOptions"
                        label="Buscar por"
                        v-model="form.searchBy"
                        hide-details
                    ></v-select>
                </v-col>
                <v-col cols="10" sm="6" md="4">
                    <v-text-field dense outlined
                        label="Buscar"
                        v-model="form.searchText"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="6" md="4">
                    <v-checkbox dense outlined
                        label="Solo convenios"
                        v-model="form.soloConvenios"
                        hide-details
                        class="ma-0"
                        color="green"
                        :true-value="1"
                        :false-value="0"
                    >
                        <template #append>
                            <v-btn icon class="susalud" dark @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>    
                        </template>
                    </v-checkbox>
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
                        class="susalud-data-table"
                    >
                        <template v-slot:[`item.host`]="{ item }" >
                            <v-btn icon
                                color="susalud"
                                @click="goHost(item.host)"
                                :title="item.host"
                                :disabled="!item.host"
                            >
                                <v-icon>mdi-web</v-icon>
                            </v-btn>
                        </template>
                        <template v-slot:[`item.convenio`]="{ item }" >
                            <v-switch dense
                                v-model="item.convenio"
                                color="green"
                                @change="saveConvenio(item)"
                                :loading="savingConvenio.includes(item.id)"
                                :disabled="!$canItem('SuAseguradora', 'Modificar')"
                            ></v-switch>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('SuAseguradora', 'Consultar') || $canItem('SuAseguradora', 'Modificar') || $canItem('SuAseguradora', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>

                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)" v-if="$canItem('SuAseguradora', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="$canItem('SuAseguradora', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="$canItem('SuAseguradora', 'Eliminar')">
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
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10" lg="10">
                    <v-pagination
                        color="susalud"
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
            icon: 'mdi-bank',
            title: 'ASEGURADORAS',
            apiResource: '/susalud/iafas',
            loading: false,
            headers: [
                { text: 'ID', value: 'id', width: 100, align: 'center' },
                { text: 'Codigo', value: 'codigo' },
                { text: 'Nombre', value: 'nombre' },
                { text: 'Descripcion', value: 'descripcion' },
                { text: 'RUC', value: 'ruc' },
                { text: 'HOST', value: 'host' },
                { text: 'CONVENIO', value: 'convenio', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            form: new Form({
                searchBy: 'nombre',
                searchText: null,
                soloConvenios: 1,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            searchByOptions: [
                { text: 'NOMBRE', value: 'nombre' },
                { text: 'CODIGO', value: 'codigo' },
                { text: 'RUC', value: 'ruc' },
            ],

            savingConvenio: [],
        }
    },
    
    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item })
        },

        async getData(resetPage = true) {
            if (resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                ...this.form.data(),
                itemsPerPage: this.itemsPerPage,
                page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                        this.items = data.data
                        this.pageCount = data.data.length==0? 0: data.meta.last_page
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
                const foundIndex = this.items.findIndex(x => x.id === item.id)
                // if (foundIndex !== -1) {
                this.items.splice(foundIndex, 1)
                // }
            } else if (action === 'edit') {
                const foundIndex = this.items.findIndex(x => x.id === item.id);
                // if (foundIndex !== -1) {
                this.items.splice(foundIndex, 1, item);
            }
        },

        goHost(host) {
            if (host) {
                window.open(host, '_blank');
            } else {
                this.$toast('warning', 'No hay host configurado para esta IAFAS');
            }
        },

        async saveConvenio(item) {
            const idIafas = item.id
            const status = item.convenio
            this.savingConvenio.push(idIafas)
            try {
                const response = await axios.put(`${this.apiResource}/${idIafas}/convenio`, { status })
                // this.setConvenio(idIafas, status)
            } catch (error) {
                this.setConvenio(idIafas, !status)
                const errorMessage = error.response?.data?.message || error.response?.data || error.message
                this.$toast('error', errorMessage)
            } finally {
                this.savingConvenio = this.savingConvenio.filter(id => id !== idIafas)
            }
        },

        setConvenio(idIafas, status) {
            var item = this.items.find(x => x.id === idIafas);
            item.convenio = status;
        },
    } 
};
</script>
