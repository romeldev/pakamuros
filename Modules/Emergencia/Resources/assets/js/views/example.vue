<template>
  <div>
    <!-- <Visitas ref="Visitas" /> -->
    <!-- <PacienteAntecedentes ref="PacienteAntecedentes" /> -->


    sexo: {{ IdTipoSexo }}
    <select v-model="IdTipoSexo">
        <option :value="null">Ninguno</option>
        <option :value="1">Masculino</option>
        <option :value="2">Femenino</option>
    </select>

    <br>
    servicios: {{ _servicios.length }}


  </div>
</template>

<script>
import Visitas from './../components/Visita/Index.vue'
import PacienteAntecedentes from './../components/Paciente/PacienteAntecedentes.vue'

export default {
    components: {
        Visitas,
        PacienteAntecedentes
    },

    mounted() {
        // this.$refs.Visitas.openForm(362248)
        // this.$refs.PacienteAntecedentes.openForm(79155)

        console.log(this.sisServicios)
    },

    data() {
        return {
            IdTipoSexo: 1,
            IdTipoEdad: 1, // anios
            Edad: 27,
            sisServicios: [
                {
                    "dServicioCodigo": "002",
                    "dServicio": "Control del recién nacido con menos de 2,500 gr. ",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00010029"
                },
                {
                    "dServicioCodigo": "002",
                    "dServicio": "Control del recién nacido con menos de 2,500 gr. ",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00010100"
                },
                {
                    "dServicioCodigo": "026",
                    "dServicio": "Tratamiento profilactico para gestante positiva a prueba rápida/ELISA VIH",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "026",
                    "dServicio": "Tratamiento profilactico para gestante positiva a prueba rápida/ELISA VIH",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "027",
                    "dServicio": "Tratamiento profilactico a niños expuestos al VIH",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00010131"
                },
                {
                    "dServicioCodigo": "050",
                    "dServicio": "Atención inmediata del recién nacido normal",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "050",
                    "dServicio": "Atención inmediata del recién nacido normal",
                    "Hosp": "S",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "051",
                    "dServicio": "Internamiento del RN con patología no quirurgica",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "051",
                    "dServicio": "Internamiento del RN con patología no quirurgica",
                    "Hosp": "S",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "052",
                    "dServicio": "Internamiento con intervención quirúrgica del RN",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "052",
                    "dServicio": "Internamiento con intervención quirúrgica del RN",
                    "Hosp": "S",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "053",
                    "dServicio": "Tratamiento de VIH-SIDA en niños y adolescentes",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "00191129"
                },
                {
                    "dServicioCodigo": "054",
                    "dServicio": "Atención de parto vaginal",
                    "Hosp": "S",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090101",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "055",
                    "dServicio": "Cesárea",
                    "Hosp": "S",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090101",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "056",
                    "dServicio": "Consulta externa",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "061",
                    "dServicio": "Atención en tópico",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "062",
                    "dServicio": "Atención por emergencia",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "063",
                    "dServicio": "Atención por emergencia con observación",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "064",
                    "dServicio": "Intervención medico-quirúrgica ambulatoria",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "064",
                    "dServicio": "Intervención medico-quirúrgica ambulatoria",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "065",
                    "dServicio": "Internamiento en EESS sin intervención quirúrgica",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000029",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "065",
                    "dServicio": "Internamiento en EESS sin intervención quirúrgica",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000029",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "066",
                    "dServicio": "Internamiento con intervención quirúrgica menor",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000029",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "067",
                    "dServicio": "Internamiento con intervención quirúrgica mayor",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000029",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "068",
                    "dServicio": "Internamiento en Unidad de Cuidados Intensivos (UCI)",
                    "Hosp": "S",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "070",
                    "dServicio": "Atención odontológica especializada",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "071",
                    "dServicio": "Apoyo al diagnóstico",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "074",
                    "dServicio": "Tratamiento de ITS en adolescentes, adultos y adultos mayores",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00100000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "112",
                    "dServicio": "PES Natimuerto",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "113",
                    "dServicio": "PES Niños",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000029",
                    "rc01_EdadMax": "00111129"
                },
                {
                    "dServicioCodigo": "114",
                    "dServicio": "PES Adulto y Adolescentes",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00120000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "116",
                    "dServicio": "PES Recién Nacido",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "60"
                },
                {
                    "dServicioCodigo": "117",
                    "dServicio": "PEA Traslado",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01101129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "0",
                    "rc01_EdadMin": "00090000",
                    "rc01_EdadMax": "00601129"
                },
                {
                    "dServicioCodigo": "900",
                    "dServicio": "Protesis dental removible",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01101129"
                },
                {
                    "dServicioCodigo": "906",
                    "dServicio": "consulta externa",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201231"
                },
                {
                    "dServicioCodigo": "907",
                    "dServicio": "Telesalud",
                    "Hosp": "N",
                    "rc01_IdSexo": "2",
                    "rc01_EdadMin": "00000000",
                    "rc01_EdadMax": "01201129"
                }
            ],
        }
    },

    computed: {
        _servicios() {
            let items = this.sisServicios


            if( this.IdTipoSexo ){

                console.log('filtrar')

                let IdSexo = null;
                if(this.IdTipoSexo==1) IdSexo = 1;
                if(this.IdTipoSexo==2) IdSexo = 0;

                console.log('sexo', IdSexo)


                items = items.filter(item => {
                    if(IdSexo!==null) {
                        return [IdSexo].includes(parseInt(item.rc01_IdSexo))
                    }else {
                        return false
                    }
                })
            }

                // $edad = $request['Edad']?? '00000000';


            return items
        }
    },

    methods: {

    },
}
</script>

<style>
</style>
