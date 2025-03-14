<template>
    <div>
        <v-card-subtitle class="py-2">
            <v-icon left>mdi-heart-pulse</v-icon>
            <span>FUNCIONES BIOLÓGICAS</span>

            <v-btn icon small @click="$refs.BuscarFB.open(form.IdAtencion)"  v-if="!readMode">
                <v-icon small>mdi-magnify</v-icon>
            </v-btn>
            <BuscarFB ref="BuscarFB" @select="handleSelectFB"/>
        </v-card-subtitle>
        <v-row class="m-2">
            <table width="100%" class="table-grey">
                <tr class="text-center">
                    <th width="80px" v-for="(item, index) in funcionesBiologicas" :key="index">{{ item.Descripcion }}</th>
                </tr>
                <tr class="text-center" v-if="Object.keys(form.SignoVital).length > 0" style="height: 30px;">
                    <td>
                        {{form.SignoVital.Temp}}
                    </td>
                    <td>
                        {{form.SignoVital.Presion}}
                    </td>
                    <td>
                        {{form.SignoVital.Fr}}
                    </td>
                    <td>
                        {{form.SignoVital.Fc}}
                    </td>
                </tr>
            </table>

            <ErrorMessage :message="form.errors.get('IdSignoVital')" />
        </v-row>
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import BuscarFB from './BuscarFB.vue';
export default {
    props: {
        form: {
            type: Object,
        },
        readMode: {
            type: Boolean,
            default: false
        }
    },

    components: {
        BuscarFB
    },
    mounted(){
        console.log('ffff::'+JSON.stringify(this.funcionesBiologicas));
        
    },

    computed: {
        ...mapState({
            funcionesBiologicas: state => state.repo.maestras.funcionesBiologicas,
        }),
    },

    methods: {
        handleSelectFB(sv) {
            this.form.IdSignoVital = sv.IdSignoVital
            this.form.SignoVital = sv
            this.$refs.BuscarFB.close()
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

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


    /* .table-grey {
        border: '#E0E0E0';
    } */

    table,th,td
    {
      border:1px solid #E0E0E0;
    }
</style>
