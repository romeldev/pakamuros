<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left color="susalud">{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="susalud" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('Contrareferencias', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="5">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="susalud" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="susalud-data-table"
                    >
                        <template v-slot:[`item.CREATED_AT`]="{ item, index }" >
                            {{ $moment(item.CREATED_AT).format('DD/MM/YYYY HH:mm A') }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon color="susalud" @click="onReport(item.ID)">
                                <v-icon>mdi-file-account</v-icon>
                            </v-btn>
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
                    <v-pagination class="mx-auto"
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
            icon: 'mdi-account-multiple-check',
            title: 'ACREDITACIONES',
            apiResource: '/susalud/acreditaciones',
            loading: false,

            headers: [
                { text: '#', value: 'ID' },
                { text: 'FECHA', value: 'CREATED_AT' },
                { text: 'AUTORIZACION', value: 'NRO_AUTORIZACION' },
                { text: 'DOCUMENTO', value: 'NUMERO_DOCUMENTO' },
                { text: 'PACIENTE', value: 'FULLNAME' },
                { text: 'IAFA', value: 'NO_IAFAS' },
                { text: 'AFILIACION', value: 'CO_AFILIACION' },
                { text: 'TX', value: 'ID_TRANSACTION' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                BuscarPor: 'Numero',
                BuscarTexto: null,
                IdEstado: null,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'Número', value: 'Numero' },
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
            ],

            sending: [],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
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

        updateItem({action, item}){
            if(action=='create'){
                // this.items.unshift(item)
                this.getData()
            } else if(action=='delete'){
                this.getData()
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1, item)
            } else if(action=='send'){
                const index = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                if(index >= 0)this.items[index]['Estado'] = item.Estado;
            }
        },

        onReport(id) {
            window.open(`/susalud/acreditaciones/${id}/reporte`, '_blank')
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
