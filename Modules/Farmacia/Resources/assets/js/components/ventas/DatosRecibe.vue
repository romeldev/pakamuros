<template>
    <v-container fluid class="pt-0">
        <label><strong>RECIBIDO POR</strong></label>
        <hr style="margin: 0px; margin-bottom: 15px;">
        <v-row>
            <v-col cols="6" sm="3" md="3">
            <v-select
                v-model="form.Recibe.IdTipoDocumento"
                :items="_tiposDocumento"
                label="Tipo Documento"
                hide-details="auto"
                outlined
                dense
                :readonly="readonly"
                :error-messages="form.errors.get('Recibe.IdTipoDocumento')"
            ></v-select>
            </v-col>
            <v-col cols="12" md="3" sm="3">
                <v-text-field
                    label="N° Documento"
                    hide-details="auto"
                    dense
                    outlined
                    v-model="form.Recibe.NroDocumento"
                    @keyup.enter="consultaIdentidad()"
                    :loading="form.busy"
                    :readonly="readonly"
                    :error-messages="form.errors.get('Recibe.NroDocumento')"
                ></v-text-field>
            </v-col>
            <v-col cols="12" md="3" sm="3">
                <v-text-field
                    label="Apellidos y Nombres"
                    hide-details="auto"
                    dense
                    outlined
                    v-model="form.Recibe.ApellidosNombre"
                    :loading="form.busy"
                    :readonly="readonly"
                    :error-messages="form.errors.get('Recibe.ApellidosNombre')"
                ></v-text-field>
            </v-col>
            <v-col cols="12" md="3" sm="3">
                <v-text-field
                    label="Dirección"
                    hide-details="auto"
                    dense
                    outlined
                    v-model="form.Recibe.Direccion"
                    :loading="form.busy"
                    :readonly="readonly"
                    :error-messages="form.errors.get('Recibe.Direccion')"
                ></v-text-field>
            </v-col>
        </v-row>
    </v-container>
</template>

<script>

export default {
    props:{
        form : { type: Object},
        tiposDocumento: { type: Array},
        readonly: { type: Boolean}
    },

    data: () => ({

    }),

    computed:{

        _tiposDocumento(){
            return this.tiposDocumento.map(item => ({...item, value : parseInt(item.value)}))
        }
    },

    methods: {
        async consultaIdentidad() {
            if( !this.form.Recibe.IdTipoDocumento || !this.form.Recibe.NroDocumento) return
            try {
                this.loadingIdentidad = true
                const params = {
                    IdTipoDocumento: this.form.Recibe.IdTipoDocumento,
                    NroDocumento: this.form.Recibe.NroDocumento,
                }
                const {data} = await this.form.get('/common/seguridad/empleados/consulta/identidad', {params})

                if(!data.success) {
                    if(data.message.includes('Code: 5114')){
                        this.$toast('warning', 'No se encontraron resultados')
                        this.identidadConsultada = false;
                        return
                    }
                    this.$toast('warning', data.message)
                    this.identidadConsultada = false;
                    return
                }

                if(data.success) {
                    this.form.Recibe.NroDocumento = data.data.NroDocumento
                    this.form.Recibe.ApellidosNombre = data.data.ApellidoPaterno+' '+data.data.ApellidoMaterno+' '+data.data.Nombres
                    this.form.Recibe.Direccion = data.data.DireccionDomicilio
                    this.form.Recibe.Imagen = data.data.Imagen
                    this.identidadConsultada = true;
                }else {
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                console.error(error.messsage)
                this.$toast('error', "Ocurrio un error al consultar los datos")
                this.identidadConsultada = false;
            } finally {
                this.loadingIdentidad = false
            }
        },
    },
}
</script>

<style scoped>
.text-warning {
    color: #ff9800 !important;
}

.text-error {
    color: #f44336 !important;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

td {
    border-top: thin solid #333;
    border-bottom: thin solid #333;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
