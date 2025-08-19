<template>
    <v-card tile outlined>
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>

            F: {{ IdFuenteFinanciamiento }}
            T: {{ IdTipoServicio }}
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- IdDiagnostico  -->
                <v-col cols="12" md="8">
                    <SelectDx
                        :error="form.errors.has('IdDiagnostico')"
                        :error-messages="form.errors.get('IdDiagnostico')"
                        ref="SelectDx"
                        :readonly="readonly"
                        :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
                        @change="changeDiagnostico"
                        return-object
                        :disabled="saving"
                    />
                </v-col>

                <!-- IdSubclasificacionDx -->
                <v-col cols="12" md="4">
                    <v-select dense outlined
                        :items="_tipos"
                        label="Tipo"
                        v-model="form.IdSubclasificacionDx"
                        hide-details="auto"
                        :error="form.errors.has('IdSubclasificacionDx')"
                        :error-messages="form.errors.get('IdSubclasificacionDx')"
                        :readonly="readonly"
                        class="my-custom-select"
                        :disabled="saving"
                    >
                        <template #append-outer>
                            <v-btn
                                color="primary" icon
                                title="Agregar"
                                @click="onCreate()"
                                :loading="saving"
                            >
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-select>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'
import { readonly } from 'vue'

export default {
    components: {
        SelectDx
    },

    props: {
        model: {
            type: Array,
            default: () => []
        },

        IdInterconsulta: {
            type: Number,
            default: null
        },

        IdTipoServicio: {
            type: Number,
            default: null
        },

        IdFuenteFinanciamiento: {
            type: Number,
            default: null
        },

        Tipo: {
            type: Number,
            default: null, // 1: solicitud, 2: respuesta
        },

        readonly: {
            type: Boolean,
            default: false
        }
    },

    data() {
        return {
            icon: 'mdi-bug',
            title: 'DIAGNÓSTICOS',
            saving: false,

            form: new Form({
                IdDiagnostico: null,
                IdSubclasificacionDx: null,
            }),
        }
    },

    computed: {
        ...mapState({
            subclasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),

        _tipos() {
            return this.subclasificacionesDx
                .filter(i => i.IdTipoServicio === this.IdTipoServicio)
                .map(i => ({ text: i.Descripcion, value: i.IdSubclasificacionDx }))
        },
    },

    methods: {
        changeDiagnostico(data) {
            this.form.IdDiagnostico = data.value || null
        },

        async onCreate() {
            if(!!this.saving) return
            try {
                this.form.IdInterconsulta = this.IdInterconsulta
                this.form.Tipo = this.Tipo
                this.saving = true
                const { data } = await this.form.post(`/common/interconsulta-diagnosticos`)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
    .my-custom-select >>> .v-input__append-outer {
        margin-top: 0 !important;
    }
</style>