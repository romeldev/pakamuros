<template>
    <div style="overflow-x: auto; min-width: 700px;">
        <table width="100%">
        <tr>
            <th class="border-bottom border-right text-center" style="width: 20px;">N°</th>
            <th class="border-bottom text-center" style="width: 44px;">HI</th>
            <th class="border-bottom text-center" style="width: 44px;">HF</th>
            <th class="border-bottom border-left">PACIENTE</th>
            <!--th class="border-bottom">N°ARCHIVO</th-->
            <th class="border-bottom text-center" style="width: 92px;">N° CUENTA</th>
            <th class="border-bottom text-center" style="width: 30px;">FF</th>
            <th class="border-bottom text-center">F. SOLICITUD</th>
            <th class="border-bottom text-center">USUARIO</th>
            <th class="border-bottom text-center" title="Hoja de filiación">FIL</th>
        </tr>
        <tr v-for="(cita, index) in citas" v-if="cita.IdCita" :key="cita.IdCita" :class="{'matched': cita.IdCuenta == Cuenta}">
            <td class="border-bottom border-right text-center">{{ index + 1 }}</td>
            <td class="border-bottom text-center">{{ cita.HoraInicio }}</td>
            <td class="border-bottom text-center">{{ cita.HoraFin }}</td>
            <td class="border-bottom border-left">{{ cita.ApellidosNombres }}</td>
            <!--td class="border-bottom">{{ cita.NroHistoria }}</td-->
            <td class="border-bottom">
                {{ cita.IdCuenta }}
                <template v-if="cita.GeneraCitaRefcon && cita.EsOrigenReferencia">
                    <v-icon small color="warning" v-if="cita.CitadoRefcon">mdi-alpha-r-circle-outline</v-icon>
                    <v-btn @click="confirmarCitarRefcon(cita)" 
                        color="primary" dark icon small
                        :loading="sending.includes(cita.IdCita)" 
                        v-if="!cita.CitadoRefcon"
                        title="Enviar"
                    >
                        <v-icon small>mdi-send</v-icon>
                    </v-btn>
                </template>
                
            </td>
            <td class="border-bottom text-center">{{ cita.TipoFinanciamiento }}</td>
            <td class="border-bottom text-center">
                {{ $moment(cita.FechaSolicitud).format('DD-MM-YYYY') + ' ' + cita.HoraSolicitud }}
            </td>
            <td class="border-bottom text-center" :title="cita.UsuarioCreaCompleto">{{ cita.UsuarioCrea }}</td>
            <td class="border-bottom text-center">
                <v-btn @click="goHojaFiliacion(cita.IdPaciente)" icon small title="Hoja de filiación">
                    <v-icon color="red">mdi-file-pdf-box</v-icon>
                </v-btn>
            </td>
        </tr>
        <RecibirCita ref="RecibirCita" @submited="submited" />
    </table>
    </div>
</template>

<script>
import RecibirCita from '../../../../../../Refcon/Resources/assets/js/components/RecibirCita/RecibirCita.vue';
export default {
    props: {
        citas: { type: Array, default: () => [] },
        Cuenta: { type: String/Number, default: null },
    },
    components:{
        RecibirCita
    },

    data(){
        return {
            sending: [],
            citaSelected: null
        }
    },

    computed:{
        /*_citas(){
            return this.citas.sort((a, b) => a.HoraInicio.localeCompare(b.HoraInicio));
        }*/
    },

    methods: {
        goHojaFiliacion(IdPaciente) {
            window.open(`/archivoclinico/pacientes/${IdPaciente}/hoja-filiacion`, '_blank')
        },
        confirmarCitarRefcon(cita) {
            if(confirm(`¿Deseas enviar la cita de ${cita.ApellidosNombres} a Referencia y Contrarreferencia?`)){
                this.citarRefcon(cita);
            }
        },
        async citarRefcon(cita){
            try {
                this.sending.push(cita.IdCita)
                const {data} = await axios.get(`/refcon/integracion/recibir-cita/${cita.IdAtencion}`)
                if(data.success){
                    this.citaSelected = cita
                    this.$toast('success', 'Citado en Refcon')
                    const cita2 = this.citas.find(item => item.IdCita == cita.IdCita)               
                    if(cita2) cita2.CitadoRefcon = true
                }
                else{
                    
                    const error = this.getErrors(data.data ?? '')
                    this.$toast('warning', data.message+'<br>'+error)
                    if(data.code == '6000'){
                        const idreferencia = Array.isArray(data.data) ? data.data.filter(data => data.error.includes('idreferencia')) : null
                        if(idreferencia) this.$refs.RecibirCita.open({cuenta:cita.IdCuenta})
                    }
                    
                }            
            } catch (error) {
                if(error.response?.status == 422) this.$toast('error', error.response.data.errors.message[0])
                else this.$toast('error', error)
            }finally{
                this.sending = this.sending.filter(x => x != cita.IdCita)
            }
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        },

        submited(res){
            if(res){
                const cita = this.citas.find(item => item.IdCita == this.citaSelected.IdCita)               
                if(cita) cita.CitadoRefcon = true
            }
        }
    },

}
</script>
<style scoped>

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #d1d1d1;
}

tr .matched {
    background-color: #90CAF9!important;
}
tr.matched > td {
    background-color: #90CAF9!important;
}
</style>
