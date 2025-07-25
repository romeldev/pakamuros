<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon color="susalud" left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-alert
                    text
                    color="susalud"
                    dense
                    v-if="!!acreditacion"
                >
                    <span class="text-caption font-weight-bold">
                        ASEGURADO:
                    </span>
                    <v-chip small color="susalud" label dark class="ml-3" @click="clickSearch('documento', acreditacion?.nroDocumento)">
                        {{ acreditacion?.noTiDocumento }}: {{ acreditacion?.nroDocumento }}
                    </v-chip>
                    <v-chip small color="susalud" label dark outlined class="ml-3" @click="clickSearch('apellidos', acreditacion?.fullname)">
                        {{ acreditacion?.fullname }}
                    </v-chip>
                </v-alert>

                <v-row>
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="filtros"
                            label="Filtro"
                            v-model="form.filtro"
                            hide-details="auto"
                            :error="form.errors.has('filtro')"
                            :error-messages="form.errors.get('filtro')"
                            :disabled="loading"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Buscar"
                            v-model="form.texto"
                            hide-details="auto"
                            :error="form.errors.has('texto')"
                            :error-messages="form.errors.get('texto')"
                            class="input-append-btn"
                            @keyup.enter="onSearch()"
                            autofocus
                        >
                            <template #append-outer>
                                <v-btn icon dark class="susalud elevation-3 py-auto" @click="onSearch()" :loading="loading"><v-icon>mdi-magnify</v-icon></v-btn>
                            </template>
                        </v-text-field>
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
                            class="susalud-data-table mt-3"
                        >
                            <template v-slot:[`item.fechaAtencion`]="{ item }" >
                                {{ item.fechaAtencion? $moment(item.fechaAtencion).format('DD/MM/YYYY'): null }}
                            </template>
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon
                                    color="susalud"
                                    title="Seleccionar"
                                    :disabled="!!selecting && selecting != item.idPaciente"
                                    :loading="selecting == item.idPaciente"
                                    @click="onSelect(item.idPaciente)"
                                >
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <v-row class="ma-0">
                    <v-col cols="12" sm="2" md="3">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
                            hide-details="auto"
                            @change="onSearch()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="9">
                        <v-pagination class="mx-auto"
                            v-model="page"
                            :length="pageCount"
                            total-visible="7"
                            @input="onSearch(false)"
                            color="susalud"
                            :disabled="loading"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InfoBeneficios from './InfoBeneficios.vue'
import InfoGeneral from './InfoGeneral.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoRegAfi from './InfoRegAfi.vue'
import InfoTitular from './InfoTitular.vue'

export default {
    components: {
        InfoGeneral,
        InfoPaciente,
        InfoRegAfi,
        InfoTitular,
        InfoBeneficios,
    },
    data() {
        return {
            icon: 'mdi-link-variant',
            title: 'VINCULAR PACIENTE',
            dialog: false,
            selecting: false,
            loading: false,
            acreditacion: null,

            form: new Form({
                filtro: 'documento',
                texto: null,
            }),

            filtros: [
                { text: 'Documento', value: 'documento' },
                { text: 'Apellidos', value: 'apellidos' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,


            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'DOCUMENTO', value: 'nroDocumento', width: 140 },
                { text: 'PACIENTE', value: 'apellidosNombres' },
                { text: 'NACIMIENTO', value: 'nacimiento' },
                { text: 'SEXO', value: 'sexo' },
                { text: 'ID', value: 'idPaciente', width: 80 },
            ],
        }
    },

    methods: {
        onAcept() {
            this.$emit('click:accept', this.acreditacion)
            this.close()
        },

        async open(acreditacion) {
            this.dialog = true
            this.acreditacion = acreditacion
        },

        close() {
            this.dialog = false
            this.acreditacion = null
            this.form.reset()
            this.form.clear()
            this.items = []
            this.page = 1,
            this.pageCount = 0
        },

        async onSelect(idPaciente) {
            try {
                this.selecting = idPaciente
                const props = { idPaciente }
                const {data} = await axios.post(`/susalud/acreditaciones/${this.acreditacion.id}/vincular-paciente`, props)
                this.acreditacion = data.data
                this.$toast('success', 'Paciente vinculado correctamente')
                this.$emit('linked', this.acreditacion)
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.selecting = null
            }
        },

        clickSearch(filtro, texto) {
            this.form.filtro = filtro
            this.form.texto = texto
            this.onSearch()
        },

        async onSearch( resetPage=true ) {
            if(resetPage) {
                this.page = 1
                this.pageCount = 0
            }
            this.items = []
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(`/susalud/buscar-pacientes`, { params })
                this.items = data.data
                this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page

            } catch (error) {
                if(error.response?.status !== 422) {
                    this.$toast('error', 'Error al buscar pacientes')
                }
            } finally {
                this.loading = false
            }
        },
    },
}
</script>

<style scoped>
    .input-append-btn >>> .v-input__append-outer {
        margin-top: 0px !important;
    }
</style>
