<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left color="susalud">{{icon}}</v-icon>
            <b>{{ title }}</b>

            <v-spacer></v-spacer>
            <v-btn icon  dark class="susalud elevation-3"
                @click="clickCrud()"
                v-if="$canItem('SuAcreditacion', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-row class="ma-3">
            <v-col cols="12" sm="6" md="3" lg="2">
                <v-select dense outlined
                    :items="filtros"
                    label="Filtro"
                    v-model="form.buscarPor"
                    hide-details="auto"
                    :error="form.errors.has('buscarPor')"
                    :error-messages="form.errors.get('buscarPor')"
                    @search="getData()"
                ></v-select>
            </v-col>
            <v-col cols="12" sm="6" md="3" lg="2">
                <v-text-field dense outlined
                    type="search" clearable
                    label="Buscar"
                    v-model="form.buscarTexto"
                    hide-details="auto"
                    :error="form.errors.has('buscarTexto')"
                    :error-messages="form.errors.get('buscarTexto')"
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <v-col cols="12" sm="6" md="3" lg="2">
                <v-text-field dense outlined
                    type="date" clearable
                    label="Fecha de atención"
                    v-model="form.fechaAtencion"
                    hide-details="auto"
                    :error="form.errors.has('fechaAtencion')"
                    :error-messages="form.errors.get('fechaAtencion')"
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>
            <v-col cols="12" sm="6" md="3" lg="2">
                <v-select dense outlined clearable
                    :items="[1,2,3]"
                    label="Prioridad"
                    v-model="form.prioridad"
                    hide-details="auto"
                ></v-select>
            </v-col>
            <v-col cols="12" sm="6" md="3" lg="2">
                <v-select dense outlined
                    :items="estados"
                    label="Estado"
                    v-model="form.estado"
                    hide-details="auto"
                    class="input-append-btn"
                >
                    <template #append-outer>
                        <v-btn icon dark class="susalud elevation-3 py-auto" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </template>
                </v-select>
            </v-col>
        </v-row>

        <v-divider class="ma-0"></v-divider>

        <v-card-text>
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
                
                <template v-slot:[`item.fechaAtencion`]="{ item }" >
                    {{ item.fechaAtencion? $moment(item.fechaAtencion).format('DD/MM/YYYY'): null }}
                </template>
                <template v-slot:[`item.fechaAutorizacion`]="{ item }" >
                    {{ item.fechaAutorizacion? $moment(item.fechaAutorizacion).format('DD/MM/YYYY HH:mm A'): null }}
                </template>
                <template v-slot:[`item.idPaciente`]="{ item }" >
                    <span v-if="!!item.idPaciente">{{ item.idPaciente }}</span>
                    <v-btn v-else x-small dark color="susalud"
                        @click="$emit('click:link', item)"
                        :disabled="!$canItem('SuAcreditacion', 'Modificar')"
                    >
                        Vincular
                    </v-btn>
                </template>
                <template v-slot:[`item.estado`]="{ item }" >
                    <AcreditacionEstado :text="item.estado" :title="item.estadoMensaje" />

                    <span v-if="item.estado === 'ERROR'" class="text-error">
                        {{ item.estadoMensaje ? item.estadoMensaje.slice(0, 7) : '' }}
                    </span>

                </template>

                <template v-slot:[`item.idTransaction`]="{ item }" >
                    <v-btn depressed x-small
                        v-if="!!item.idTransaction"
                        @click="showTransaction(item.idTransaction)"
                    >{{ item.idTransaction }}</v-btn>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon
                        color="susalud"
                        @click="onReport(item.id)"
                        v-if="!!item.nroAutorizacion && $canItem('SuAcreditacion', 'Consultar')"
                    >
                        <v-icon>mdi-file-account</v-icon>
                    </v-btn>
                    <v-btn icon color="orange"
                        @click="generaAutorizacion(item.id)"
                        title="Autorización automática"
                        :loading="generating.includes(item.id)"
                        v-if="item.estado !== 'CANCELADO' && !item.nroAutorizacion && $canItem('SuAcreditacion', 'Modificar')"
                    >
                        <v-icon>mdi-send</v-icon>
                    </v-btn>
                    <v-btn icon color="info"
                        @click="clickCrud('create', item)"
                        title="Autorización supervisada"
                        v-if="item.estado !== 'CANCELADO' && !item.nroAutorizacion && $canItem('SuAcreditacion', 'Modificar')"
                    >
                        <v-icon>mdi-invoice-text-send</v-icon>
                    </v-btn>

                    <v-btn icon
                        color="grey"
                        @click="onDelete(item)"
                        v-if="!item.nroAutorizacion && $canItem('SuAcreditacion', 'Eliminar')"
                        :loading="deleting.includes(item.id)"
                        :disabled="deleting.length > 0"
                        title="Anular acreditación"
                    >
                        <v-icon>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <v-row>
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
                        color="susalud"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-actions>

        <TransaccionForm ref="TransaccionForm" />
    </v-card>
</template>

<script>
import AcreditacionEstado from './AcreditacionEstado.vue'
import TransaccionForm from './../Transaccion/TransaccionForm.vue'
export default {
    components: {
        AcreditacionEstado,
        TransaccionForm,
    },
    data() {
        return {
            icon: 'mdi-account-multiple-check',
            title: 'ACREDITACIONES',
            apiResource: '/susalud/acreditaciones',
            loading: false,

            headers: [
                { text: '#', value: 'id' },
                { text: 'F.ATENCION', value: 'fechaAtencion' },
                { text: 'DOCUMENTO', value: 'nroDocumento' },
                { text: 'NOMBRE', value: 'fullname' },
                { text: 'PACIENTE', value: 'idPaciente' },
                { text: 'ASEGURADORA', value: 'noAseguradora' },
                { text: 'AUTORIZACION', value: 'nroAutorizacion' },
                { text: 'AFILIACION', value: 'coAfiliacion' },
                { text: 'TX', value: 'idTransaction' },
                { text: 'ESTADO', value: 'estado', align: 'center' },
                { text: 'PRIORIDAD', value: 'prioridad', align: 'center' },
                { text: '', value: 'actions', width: 200, align: 'center' },
            ],

            form: new Form({
                buscarPor: 'documento',
                buscarTexto: null,
                IdEstado: null,
                prioridad: null,
                estado: 'TODOS',
                fechaAtencion: null,
                // fechaAtencion: this.$moment().format('YYYY-MM-DD'),
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'Documento', value: 'documento' },
                { text: 'Apellidos', value: 'apellidos' },
                { text: 'Identificador', value: 'id' },
            ],

            sending: [],

            generating: [],
            deleting: [],

            estados: [
                { text: 'TODOS', value: 'TODOS' },
                { text: 'PENDIENTE', value: 'PENDIENTE' },
                { text: 'AUTORIZADA', value: 'AUTORIZADA' },
                { text: 'ERROR', value: 'ERROR' },
                // { text: 'RECHAZADA', value: 'RECHAZADA' },
            ]
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        showTransaction(id) {
            this.$refs.TransaccionForm.open({ action: 'show', item: { id } })
        },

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
                this.getData()
            } else if(action=='delete'){
                // const foundIndex = this.items.findIndex(x => x.id == item.id)
                // this.items.splice(foundIndex, 1)
                this.getData()
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.id == item.id)
                this.items.splice(foundIndex, 1, item)
            } else if(action=='send'){
                const index = this.items.findIndex(x => x.id == item.id)
                if(index >= 0)this.items[index]['Estado'] = item.Estado;
            }
        },

        onReport(id) {
            window.open(`/susalud/acreditaciones/${id}/reporte`, '_blank')
        },

        async generaAutorizacion(id) {
            try {
                this.generating.push(id)
                const {data} = await axios.post(`/susalud/acreditaciones/${id}/genera-autorizacion`)
                const acreditacion = data.data
                this.updateItem({action: 'edit', item: acreditacion})
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message
                this.$toast('error', `No se pudo generar la autorización: para la acreditación ${id}. ${errorMessage}`)
            } finally {
                this.generating.splice(this.generating.indexOf(id), 1)
            }
        },

        async onDelete(item) {
            const id = item.id
            try {
                this.deleting.push(id)
                await axios.delete(`/susalud/acreditaciones/${id}`)
                this.updateItem({action: 'delete', item})
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message
                this.$toast('error', `No se pudo anular a acreditacion ${id}. ${errorMessage}`)
            } finally {
                this.deleting.splice(this.deleting.indexOf(id), 1)
            }
        },
    }
}
</script>

<style scoped>
    .input-append-btn >>> .v-input__append-outer {
        margin-top: 0px !important;
    }
</style>
