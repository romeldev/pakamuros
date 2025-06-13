<template>
    <div>
        <v-card-subtitle class="py-2">
            <v-icon size="20" left>mdi-heart-pulse</v-icon>
            <span>SIGNOS VITALES</span>

            <v-btn icon small @click="$refs.BuscarSV.open(form.IdAtencion)"  v-if="!readMode">
                <v-icon color="primary" small>mdi-magnify</v-icon>
            </v-btn>
            <BuscarSV ref="BuscarSV" @select="handleSelectSV"/>
        </v-card-subtitle>
        <v-card-text class="pt-0">
            <v-row class="ma-n1">
            <table width="100%" class="table-grey">
                <tr class="text-center">
                    <th width="80px">T°</th>
                    <th width="80px">PA</th>
                    <th width="80px">FR</th>
                    <th width="80px">FC</th>
                    <th width="80px">O2</th>
                    <th width="80px">Peso</th>
                    <th width="80px">Talla</th>
                    <th width="80px">PAB</th>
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
                    <td>
                        {{form.SignoVital.Sato2}}
                    </td>
                    <td>
                        {{form.SignoVital.Peso}}
                    </td>
                    <td>
                        {{form.SignoVital.Talla}}
                    </td>
                    <td>
                        {{form.SignoVital.Pab}}
                    </td>
                </tr>
            </table>

            <ErrorMessage :message="form.errors.get('IdSignoVital')" />
        </v-row>
        </v-card-text>
    </div>
</template>

<script>
import BuscarSV from './BuscarSV.vue'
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
        BuscarSV
    },

    methods: {
        handleSelectSV(sv) {
            this.form.IdSignoVital = sv.IdSignoVital
            this.form.SignoVital = sv
            this.$refs.BuscarSV.close()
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
