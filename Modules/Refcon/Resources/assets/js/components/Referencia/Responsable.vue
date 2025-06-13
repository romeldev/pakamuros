<template>
    <!-- <v-row> -->
        <v-card outlined elevation="2">
        <v-card-subtitle style="width: 100%;" class="font-weight-bold py-2">{{ title }}</v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
        <!-- CodigoDocumento -->
        <v-col cols="12" sm="6" md="6">
            <v-select dense outlined
                :items="meta.documentos"
                label="Tipo Documento"
                v-model="form[formKey].CodigoDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.CodigoDocumento`)"
                :error-messages="form.errors.get(`${formKey}.CodigoDocumento`)"
                :readonly="readonly"
            ></v-select>
        </v-col>
        <!-- NroDocumento -->
        <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                label="N° Documento"
                v-model="form[formKey].NroDocumento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.NroDocumento`)"
                :error-messages="form.errors.get(`${formKey}.NroDocumento`)"
                append-icon="mdi-magnify"
                @click:append="buscarResponsable()"
                @keyup.enter="buscarResponsable()"
                :loading="searching"
                :disabled="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
       <!-- SOLO TUTOR -->
        <template v-if="reriredTutor">
            <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                label="Apellido Paterno"
                v-model="form[formKey].ApellidoPaterno"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.ApellidoPaterno`)"
                :error-messages="form.errors.get(`${formKey}.ApellidoPaterno`)"
                :loading="searching"
                :readonly="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
        <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                label="Apellido Materno"
                v-model="form[formKey].ApellidoMaterno"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.ApellidoMaterno`)"
                :error-messages="form.errors.get(`${formKey}.ApellidoMaterno`)"
                :loading="searching"
                :readonly="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
        <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                label="Nombres"
                v-model="form[formKey].Nombres"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.Nombres`)"
                :error-messages="form.errors.get(`${formKey}.Nombres`)"
                :loading="searching"
                :readonly="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
        <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                label="Celular"
                v-model="form[formKey].Celular"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.Celular`)"
                :error-messages="form.errors.get(`${formKey}.Celular`)"
                :loading="searching"
                :readonly="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
        </template>
        
         <!-- _fullname -->
        <v-col cols="12" v-if="!reriredTutor">
            <v-text-field dense outlined
                label="Personal"
                :value="_fullname"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.ApellidoPaterno`) || form.errors.has(`${formKey}.ApellidoMaterno`) || form.errors.has(`${formKey}.Nombres`)"
                :error-messages="form.errors.get(`${formKey}.ApellidoPaterno`) || form.errors.get(`${formKey}.ApellidoMaterno`) || form.errors.get(`${formKey}.Nombres`)"
                readonly
            ></v-text-field>
        </v-col>
        <!-- CodigoProfesion -->
        <v-col cols="12" v-if="!reriredTutor">
            <v-autocomplete dense outlined
                :items="meta.profesiones"
                :label="`Profesión ${form[formKey].CodigoProfesion? '('+form[formKey].CodigoProfesion+')': '' }`"
                v-model="form[formKey].CodigoProfesion"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.CodigoProfesion`)"
                :error-messages="form.errors.get(`${formKey}.CodigoProfesion`)"
                @change="changeProfesion"
                :readonly="readonly"
                :clearable="clearable"
            ></v-autocomplete>
        </v-col>
        <!-- CodigoColegio -->
        <v-col cols="12" v-if="!reriredTutor">
            <v-autocomplete dense outlined
                :items="meta.colegios"
                :label="`Colegio ${form[formKey].CodigoColegio? '('+form[formKey].CodigoColegio+')': '' }`"
                v-model="form[formKey].CodigoColegio"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.CodigoColegio`)"
                :error-messages="form.errors.get(`${formKey}.CodigoColegio`)"
                :readonly="readonly"
                :clearable="clearable"
            ></v-autocomplete>
        </v-col>
        <!-- CodigoSexo -->
        <v-col cols="12" sm="6" md="6">
            <v-select dense outlined
                :items="meta.sexos"
                label="Sexo"
                v-model="form[formKey].CodigoSexo"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.CodigoSexo`)"
                :error-messages="form.errors.get(`${formKey}.CodigoSexo`)"
                :readonly="readonly"
            ></v-select>
        </v-col>
        <!-- FechaNacimiento -->
        <v-col cols="12" sm="6" md="6">
            <v-text-field dense outlined
                type="date"
                label="F. Nacimiento"
                v-model="form[formKey].FechaNacimiento"
                hide-details="auto"
                :error="form.errors.has(`${formKey}.FechaNacimiento`)"
                :error-messages="form.errors.get(`${formKey}.FechaNacimiento`)"
                :readonly="readonly"
                :clearable="clearable"
            ></v-text-field>
        </v-col>
        </v-row>
        </v-card-text>
        </v-card>
    <!-- </v-row> -->

</template>

<script>

export default {
    props: {
        meta: { type: Object },
        form: { type: Object },
        formKey: { type: String },
        title: { type: String },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            searching: false,
        }
    },

    computed: {
        _fullname() {
            let value = ''
            if(this.form[this.formKey].ApellidoPaterno) value += this.form[this.formKey].ApellidoPaterno
            if(this.form[this.formKey].ApellidoMaterno) value += ` ${this.form[this.formKey].ApellidoMaterno}`
            if(this.form[this.formKey].Nombres) value += ` ${this.form[this.formKey].Nombres}`
            return value
        },

        reriredTutor(){
            return this.formKey == 'ResponsableTutor'
        },
    },

    methods: {
        changeProfesion() {
            if(this.form[this.formKey].CodigoProfesion) {
                const profesion = this.meta.profesiones.find(x => x.value == this.form[this.formKey].CodigoProfesion)
                this.form[this.formKey].CodigoColegio = profesion.CodigoColegio
                this.form[this.formKey].DescColegio = profesion.DescColegio
            }else {
                this.form[this.formKey].CodigoColegio = null
                this.form[this.formKey].DescColegio = null
            }
        },

        async buscarResponsable(){
            try {
                this.searching = true
                const params = {
                    CodigoDocumento: this.form[this.formKey].CodigoDocumento,
                    NroDocumento: this.form[this.formKey].NroDocumento,
                }
                const res = await axios.get(this.formKey == 'ResponsableTutor' ? '/refcon/consulta-identidad' : '/refcon/buscar-responsable', {params})
                const data  = res.data.data
                this.clearForm(this.form[this.formKey]);
                if(data) {
                    this.form[this.formKey].IdEmpleado = data.IdEmpleado
                    this.form[this.formKey].CodigoDocumento = data.CodigoDocumento
                    this.form[this.formKey].NroDocumento = data.NroDocumento
                    this.form[this.formKey].ApellidoPaterno = data.ApellidoPaterno
                    this.form[this.formKey].ApellidoMaterno = data.ApellidoMaterno
                    this.form[this.formKey].Nombres = data.Nombres
                    this.form[this.formKey].CodigoProfesion = data?.CodigoProfesion
                    this.form[this.formKey].CodigoColegio = data?.CodigoColegio
                    this.form[this.formKey].DescColegio = data?.DescColegio
                    this.form[this.formKey].CodigoSexo = data.CodigoSexo
                    this.form[this.formKey].FechaNacimiento = data.FechaNacimiento
                    this.form[this.formKey].Celular = null
                }else {
                    this.$toast('warning', res.data?.message)
                }
            } catch (error) {
                if(error.response?.status === 404) {
                    this.$toast('warning', 'No se encontraron resultados')
                }else if(error.response?.status === 422) {
                    if(error.response.data.NroDocumento) this.form.errors.set(`${this.formKey}.NroDocumento`, error.response.data.NroDocumento)
                    if(error.response.data.CodigoDocumento) this.form.errors.set(`${this.formKey}.CodigoDocumento`, error.response.data.CodigoDocumento)
                    this.$toast('error', error.message)
                }
                else {
                    this.$toast('error', 'Ocurrió un error al buscar el responsable.')
                }
            } finally {
                this.searching = false
            }
        },

        clearForm(form) {
            Object.keys(form).forEach(key => {
                if(!['Tipo','CodigoDocumento'].includes(key))
                    this.$set(form, key, null)
            })
        },
    }
}
</script>

<style>

</style>
