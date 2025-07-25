<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="10" sm="6" md="4">
                    <v-select dense outlined clearable
                        :items="operaciones"
                        label="Operacion"
                        v-model="form.reqCode"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="10" sm="6" md="4">
                    <v-text-field dense outlined
                        type="date"
                        label="Fecha"
                        v-model="form.createdAt"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="6" md="4">
                    <v-checkbox dense outlined
                        label="Solo errores"
                        v-model="form.soloErrores"
                        hide-details
                        class="ma-0"
                        color="error"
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
                        <template v-slot:[`item.createdAt`]="{ item }" >
                            {{ item.createdAt ? $moment(item.createdAt).format('DD/MM/YYYY HH:mm:ss.SSS') : '' }}
                        </template>
                        <template v-slot:[`item.error`]="{ item }" >
                            <v-icon v-if="!!item.error" color="error">mdi-alert-circle</v-icon>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon
                                @click="clickCrud('show', item)" 
                                v-if="$canItem('SuTransaccion', 'Consultar')"
                                color="susalud"
                            >
                                <v-icon >mdi-eye</v-icon>
                            </v-btn>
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
            icon: 'mdi-cube-outline',
            title: 'TRANSACCIONES',
            apiResource: '/susalud/transacciones',
            loading: false,
            headers: [
                { text: 'ID', value: 'id', width: 100, align: 'center' },
                { text: 'FECHA', value: 'createdAt' },
                { text: 'CODIGO', value: 'reqCode' },
                { text: '', value: 'error', width: 60, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            form: new Form({
                reqCode: null,
                createdAt: null,
                soloErrores: 0,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            operaciones: [
                '278_CON_ENT_VINC',
                // '278_RES_ENT_VINC',
                '270_REGAFI',
                // '271_REGAFI',
                '270_CON_ASE',
                // '271_CON_NOM',
                '271_CON_COD',
                '271_SOL_AUT',
                // '977_RES_AUT',
                '271_LOGACRE_INSERT',
                '271_LOG_ACRE_INSERT',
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
