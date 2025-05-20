<template>
    <v-card flat tile>
        <v-card-text>
            <div style="width: 200px" class="mb-n4 mt-n4">
                    <v-text-field dense rounded small
                        type="tel" outlined clearable
                        label="N° Cuenta"
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has('IdCuenta')"
                        :error-messages="form.errors.get('IdCuenta')"
                        append-icon="mdi-magnify"
                        @click:append="buscarAtencion()"
                        @keyup.enter="buscarAtencion()"
                        :loading="loadingAtencion"
                        :disabled="loadingAtencion"
                        @keypress="onlyNumber($event)"
                        @input="validarRangoCuenta"
                        maxlength="8"
                    ></v-text-field>
            </div>
                <!-- <v-col cols="6" md="4">
                    <v-btn color="info" outlined rounded class="ml-2" @click="openBuscarPaciente()">
                        Paciente
                        <v-icon class="ml-2">mdi-magnify</v-icon>
                    </v-btn>
                </v-col> -->
            <!-- </v-row> -->
        </v-card-text>

        <BuscarPaciente ref="BuscarPaciente" @click:select="handleBuscarPaciente"/>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-file',
            title: 'CUENTA',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdCuenta: null,
            }),

            loadingAtencion: false,
            loadingAtencionPaciente: false,
        }
    },

    methods: {
        clearForm() {
            this.form.clear()
            this.form.reset()
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        validarRangoCuenta() {
            let accountNumber = this.form.IdCuenta;
            
            // Si es null/undefined, lo convierte a string vacío
            accountNumber = accountNumber || '';
            
            // Si excede 8 dígitos, recorta el valor
            if (accountNumber.length > 8) {
                this.form.IdCuenta = accountNumber.slice(0, 8);
                return;
            }
            
            // Valida la longitud mínima (6) solo al buscar o perder foco
            if (accountNumber.length > 0 && accountNumber.length < 6) {
                this.form.errors.set('IdCuenta', 'Ingresa un N° de Cuenta válido');
            } else {
                this.form.errors.clear('IdCuenta');
            }
        },
        async buscarAtencion() {

            this.$emit('onClear')
            try {
                this.loadingAtencion = true
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get(`/ce/triajes/buscar/atencion-cuenta`, {params})
                this.emitResults(data)
            } catch (error) {
                if( error.response.status == 404){
                    this.$toast('warning', 'La cuenta no existe', { position: 'toast-top-center' })
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.loadingAtencion = false
            }
        },

        async handleBuscarPaciente({item}) {
            this.$refs.BuscarPaciente.close()
            try {
                this.loadingAtencionPaciente = true
                const {data} = await this.form.get(`/ce/triajes/buscar/atencion-paciente/${item.IdPaciente}`)
                this.form.IdCuenta = data.atencion.IdCuenta
                this.emitResults(data)
            } catch (error) {
                if( error.response.status == 404){
                    this.$toast('warning', 'El paciente no existe', {position: 'toast-top-center'})
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.loadingAtencionPaciente = false
            }
        },

        emitResults(data){
            const {atencion, paciente, triaje } = data
            if(triaje && triaje.TriajeEdad) {
                this.$toast('warning', 'Ya se registro el triaje para esta cuenta')
                return
            }
            this.$emit('searched', data)
        },

        openBuscarPaciente() {
            this.$refs.BuscarPaciente.open()
        },
    }
}
</script>

<style scoped>

</style>
