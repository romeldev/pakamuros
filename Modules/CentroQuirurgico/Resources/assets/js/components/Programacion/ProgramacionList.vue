<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('ProgramacionCqx', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>

            <v-btn color="#107D42" dark small
                @click="generarReporte()"
                :loading="loadingReporte"
            >
                <v-icon>mdi-microsoft-excel</v-icon>Exportar
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row dense>
                <!-- FechaInicio -->
                <v-col cols="6" sm="4" md="4">
                    <v-text-field dense outlined
                        clearable
                        type="date"
                        label="Desde"
                        v-model="form.FechaInicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-message="form.errors.get('FechaInicio')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- FechaFin -->
                <v-col cols="6" sm="4" md="4">
                    <v-text-field dense outlined
                        clearable
                        type="date"
                        label="Hasta"
                        v-model="form.FechaFin"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-message="form.errors.get('FechaFin')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- IdSala -->
                <v-col cols="12" sm="4" md="4">
                    <v-select dense outlined
                        clearable
                        :items="[1,2,3,4,5,6]"
                        label="Sala"
                        v-model="form.IdSala"
                        hide-details="auto"
                        :error="form.errors.has('IdSala')"
                        :error-message="form.errors.get('IdSala')"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <!-- BuscarTexto -->
                <v-col cols="10" sm="10" md="6">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar Filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 180px;">
                                <v-select dense outlined
                                    :items="filtros" clearable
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
                <!-- Buscar -->
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mt-2 mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaProg`]="{ item }" >
                            {{  $moment(item.FechaProg).format('DD/MM/YYYY') }}
                        </template>
                        <template v-slot:[`item.Diagnosticos`]="{ item }" >
                            <div v-html="diagnosticosText(item.Diagnosticos)"
                                :title="item.Diagnosticos.map(x => `${x.Codigo}: ${x.Descripcion}`).join('\n')"
                            ></div>
                        </template>
                        <template v-slot:[`item.Procedimientos`]="{ item }" >
                            <div v-html="procedimientosText(item.Procedimientos)"
                                :title="item.Procedimientos.map(x => `${x.Codigo}: ${x.Nombre}`).join('\n')"
                            ></div>
                        </template>

                        <template v-slot:[`item.EsColegiatura`]="{ item }" >
                            <v-icon small color="success" v-if="item.EsColegiatura">mdi-check</v-icon>
                            <v-icon small color="error" v-else>mdi-close</v-icon>
                        </template>
                        <template v-slot:[`item.EsProgramado`]="{ item }" >
                            <v-icon small color="success" v-if="item.EsProgramado">mdi-check</v-icon>
                            <v-icon small color="error" v-else>mdi-close</v-icon>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('ProgramacionCqx', 'Consultar') || $canItem('ProgramacionCqx', 'Modificar') || $canItem('ProgramacionCqx', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('ProgramacionCqx', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('ProgramacionCqx', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('ProgramacionCqx', 'Eliminar')">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                            <v-btn @click="goAtencion(item)" x-small rounded outlined
                                color="info" title="Entrar en la atencion">
                                Atención
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select
                        dense
                        outlined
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
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto" color="cqx"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calendar-account-outline',
            title: 'CQX - PROGRAMACIONES',
            apiResource: '/cqx/programaciones',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdProgramacion' },
                { text: 'Fecha', value: 'FechaProg' },
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Sala', value: 'Sala' },
                { text: 'Tipo', value: 'TipoCirugia' },
                { text: 'Orden', value: 'Orden' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                { text: 'Edad', value: 'Edad' },
                { text: 'Diagnostico', value: 'Diagnosticos' },
                { text: 'Procedimiento', value: 'Procedimientos' },
                // { text: 'Comorbilidad', value: 'Comorbilidades' },
                { text: 'Especialidad', value: 'Especialidad' },
                { text: 'T.Anestesia', value: 'TipoAnestesia' },
                { text: 'Cirujano', value: 'Cirujanos' },
                { text: 'Anestesiologo', value: 'Anestesiologos' },
                { text: 'Observación', value: 'Observaciones' },
                { text: 'Tiempo', value: 'TiempoHoras' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                FechaInicio: this.$moment().format('YYYY-MM-DD'),
                FechaFin: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                IdSala: null,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            loadingReporte: false,
        }
    },
    mounted() {
        this.getData()
    },

    methods: {
        procedimientosText(items) {
            let lines = []
            for(let item of items){
                let text = `${item.Codigo}: ${item.Nombre}`
                if(text.length > 30){
                    text = text.substring(0, 30) + '...'
                }
                lines.push(text)
            }
            return lines.join('<br>')
        },

        diagnosticosText(items) {
            let lines = []
            for(let item of items){
                let text = `${item.Codigo}: ${item.Descripcion}`
                if(text.length > 30){
                    text = text.substring(0, 30) + '...'
                }
                lines.push(text)
            }
            return lines.join('<br>')
        },

        goAtencion(item ){
            this.$router.push({name: 'cqx.atencion.index', params: {id: item.IdAtencion}})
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
            if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdProgramacion == item.IdProgramacion)
                this.items.splice(foundIndex, 1, item)
            }else {
                this.getData()
            }
        },

        generarReporte() {
            const params = [
                `FechaInicio=${this.form.FechaInicio}`,
                `FechaFin=${this.form.FechaFin}`,
                `IdSala=${this.form.IdSala}`,
                `BuscarPor=${this.form.BuscarPor}`,
                `BuscarTexto=${this.form.BuscarTexto}`,
            ]

            const url = `${this.apiResource}/generar/reporte?${params.join('&')}`
            window.open(url, '_blank')

        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
