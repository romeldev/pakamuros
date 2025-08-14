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
                <v-col cols="12">
                    <SelectDx
                        :error="form.errors.has('IdDiagnostico')"
                        :error-messages="form.errors.get('IdDiagnostico')"
                        ref="SelectDx"
                        :readonly="readonly"
                        :IdFuenteFinanciamiento="IdFuenteFinanciamiento"
                        @change="changeDiagnostico"
                        return-object
                    />
                </v-col>

                <!-- IdSubClasificacionDx -->
                <v-col cols="12">
                    <v-select dense outlined
                        :items="_tipos"
                        label="Tipo"
                        v-model="form.IdSubClasificacionDx"
                        hide-details="auto"
                        :error="form.errors.has('IdSubClasificacionDx')"
                        :error-messages="form.errors.get('IdSubClasificacionDx')"
                        :readonly="readonly"
                    ></v-select>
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

        IdTipoServicio: {
            type: Number,
            default: null
        },

        IdFuenteFinanciamiento: {
            type: Number,
            default: null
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

            form: new Form({
                IdDiagnostico: null,
                IdSubClasificacionDx: null,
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
                .map(i => ({ text: i.Descripcion, value: i.IdSubClasificacionDx }))
        },
    },

    methods: {
        changeDiagnostico(data) {
            this.form.IdDiagnostico = data.value || null
        },

        async onSubmit() {
            if(!!this.saving) return
            try {
                this.saving = true
                const { data } = await this.form.put(`/common/interconsultas/${this.solicitud.IdInterconsulta}/especialista`)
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