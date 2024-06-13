<template>
    <v-dialog v-model="dialog" width="1100" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <Ingreso v-if="meta.ParametrosIngreso.length > 0" :parametros="meta.ParametrosIngreso" />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Egreso v-if="meta.ParametrosEgreso.length > 0" :parametros="meta.ParametrosEgreso" />
                    </v-col>
                    <v-col v-if="meta.ParametrosEgreso.length > 0" class="text-center" cols="12" sm="6">
                        <strong>BALANCE =</strong> 
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Ingreso from '../BalanceHidrico/Ingreso.vue'
import Egreso from '../BalanceHidrico/Egreso.vue'
export default {
    components: {
        Ingreso,
        Egreso
    },
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-scale-balance',
            title: 'Hoja de Balance',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/signos-vitales',
            items: [],

            form:  new Form({
                Transfusiones: null,
            }),

            meta:{
                ParametrosIngreso: [],
                ParametrosEgreso: []
            },
            message: 'xxxx'
        }
    },

    methods: {
        async open(){
            this.dialog = true
            this.getMeta()
        },

        close(){
            this.dialog = false
            this.items = []
            this.config.reset()
            this.config.clear()
        },

        async getMeta() {
            try {
                this.loading = true
                const params = {
                    service: 'getMetaBalanceHidrico', 
                }
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style>
    .vertical-text {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        word-break: break-word;
        width: 25px;
        white-space: normal;
        transform: rotate(180deg);
    }
    .form-celda {
        width: 15%;
    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
    }

    .input-cell-center {
        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
