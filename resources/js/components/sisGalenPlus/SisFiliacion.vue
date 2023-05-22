<template>
  <v-app id="inspire">
    <v-main class="mx-8 pt-3">
      <v-card>
        <v-card-title>
          <v-row class="py-0">
            <v-col cols="3" class="py-0">
              <v-select
                :items="docTypes"
                v-model="searchSisFil.docType"
                label="Tipo Documento"
                item-value="id"
                item-text="name"
              ></v-select>
            </v-col>
            <v-col cols="3" class="py-0">
              <v-text-field
                v-model="searchSisFil.nroDoc"
                :rules="notNullRule"
                label="N° Documento"
                required
                v-on:keyup.enter="buscarSis"
              ></v-text-field>
            </v-col>
            <v-col cols="3" class="py-0">
              <v-btn color="primary" @click="buscarSis"> Buscar </v-btn>
            </v-col>
          </v-row>
        </v-card-title>
        <v-card-text>
          <v-form v-model="valid">
            <v-row class="py-0">
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.idSiasis"
                  :rules="notNullRule"
                  label="Id Sia SIS"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Codigo"
                  :rules="notNullRule"
                  label="Codigo"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  v-model="sisFiliacion.AfiliacionDisa"
                  :rules="notNullRule"
                  label="Afiliación Disa"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.AfiliacionTipoFormato"
                  :rules="notNullRule"
                  label="Tip. Formato"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.AfiliacionNroFormato"
                  :rules="notNullRule"
                  label="N° Formato"
                  required
                ></v-text-field>
              </v-col>
            </v-row>
            <v-row class="py-0">
              <v-col cols="2" class="py-0">
                <v-text-field
                  v-model="sisFiliacion.CodigoEstablAdscripcion"
                  :rules="notNullRule"
                  label="Codigo Establecimiento Adscripcion"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.AfiliacionFecha"
                  :rules="notNullRule"
                  label="Fecha de afiliacion"
                  required
                ></v-text-field>
              </v-col>
            </v-row>
            <v-row class="py-0">
              <v-col cols="3" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Paterno"
                  :rules="notNullRule"
                  label="Ape. Paterno"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="3" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Materno"
                  :rules="notNullRule"
                  label="Ape. Materno"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="3" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Pnombre"
                  :rules="notNullRule"
                  label="Primer Nombre"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="3" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Onombres"
                  label="Segundo nombre"
                  required
                ></v-text-field>
              </v-col>
            </v-row>
            <v-row class="py-0">
              <v-col cols="2" class="py-0">
                <v-container class="px-0" fluid>
                  <v-switch
                    :disabled="formDisable"
                    v-model="sisFiliacion.Genero"
                    :label="`${sisFiliacion.Genero ? 'Hombre' : 'Mujer'}`"
                  ></v-switch>
                </v-container>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Fnacimiento"
                  :rules="notNullRule"
                  label="Fecha de nacimiento"
                  hint="AÑO-MES-DIA"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.IdDistritoDomicilio"
                  :rules="notNullRule"
                  label="Id Distrito Domicilio"
                  required
                ></v-text-field>
              </v-col>
              <v-col cols="2" class="py-0">
                <v-container class="px-0" fluid>
                  <v-switch
                    :disabled="formDisable"
                    v-model="sisFiliacion.Estado"
                    :label="`${sisFiliacion.Estado ? 'Inactivo' : 'Activo'}`"
                  ></v-switch>
                </v-container>
              </v-col>
              <v-col cols="2" class="py-0" v-if="false">
                <v-text-field
                  :disabled="formDisable"
                  v-model="sisFiliacion.Fbaja"
                  :rules="notNullRule"
                  label="Fecha de Baja"
                  hint="AÑO-MES-DIA"
                  required
                ></v-text-field>
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="primary" @click="save">GUARDAR</v-btn>
        </v-card-actions>
      </v-card>
    </v-main>
  </v-app>
</template>

<script>
const fecha = (strFecha) =>
  `${strFecha.substr(6, 2)}-${strFecha.substr(4, 2)}-${strFecha.substr(0, 4)}`;
const estado = (intEstado) => (intEstado == "1" ? true : false);
export default {
  data: () => ({
    valid: false,
    formDisable: true,
    notNullRule: [(v) => !!v || "is required"],
    emailRules: [
      (v) => !!v || "E-mail is required",
      (v) => /.+@.+/.test(v) || "E-mail must be valid",
    ],
    sisFiliacion: {
      idSiasis: null,
      Codigo: null,
      AfiliacionDisa: null,
      AfiliacionTipoFormato: null,
      AfiliacionNroFormato: null,
      DocumentoTipo: null,
      CodigoEstablAdscripcion: null,
      AfiliacionFecha: null,
      Paterno: null,
      Materno: null,
      Pnombre: null,
      Onombres: null,
      Genero: true,
      Fnacimiento: null,
      IdDistritoDomicilio: null,
      Estado: true,
      Fbaja: null,
      DocumentoNumero: null,
      MotivoBaja: null,
      FBajaOK: null,
    },
    sisFiliacionOriginal: {
      idSiasis: null,
      Codigo: 7,
      AfiliacionDisa: 160,
      AfiliacionTipoFormato: null,
      AfiliacionNroFormato: null,
      DocumentoTipo: null,
      CodigoEstablAdscripcion: '0000004210',
      AfiliacionFecha: null,
      Paterno: null,
      Materno: null,
      Pnombre: null,
      Onombres: null,
      Genero: true,
      Fnacimiento: null,
      IdDistritoDomicilio: null,
      Estado: true,
      Fbaja: null,
      DocumentoNumero: null,
      MotivoBaja: null,
      FBajaOK: null,
    },
    docTypes: [
      { id: 1, name: "DNI" },
      { id: 3, name: "CARNET EXTRANJERIA" },
    ],
    searchSisFil: {
      docType: 3,
      nroDoc: null,
    },
  }),
  methods: {
    save() {
      axios
        .post("/api/sisgalenplus/filiacionsis/store", this.sisFiliacion)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.clear();
          }else{
            Toast.fire({
              icon: "error",
              title: data.message,
            });
            this.clear();
          }
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
          if (error.response.status == 422) {
            //console.log(errors);
            this.errors = error.response.data.errors;
          } else {
          }
          // console.log(error.config);
        });
    },
    clear() {
      this.sisFiliacion = Object.assign({}, this.sisFiliacionOriginal);
    },
    llenarDatos(afiliacion) {
      let codigo = afiliacion[7].substr(0, 1);
      let idSiasis = parseInt(afiliacion[7].substr(1));
      let tipoformato_Nroformato_afiliacion = afiliacion[15].split("-");
      (this.sisFiliacion.idSiasis = idSiasis),
        (this.sisFiliacion.Codigo = codigo),
        //(this.sisFiliacion.AfiliacionDisa = null),
        (this.sisFiliacion.AfiliacionTipoFormato = tipoformato_Nroformato_afiliacion[0]),
        (this.sisFiliacion.AfiliacionNroFormato = tipoformato_Nroformato_afiliacion[1]),
        (this.sisFiliacion.DocumentoTipo = afiliacion[0]),
        //(this.sisFiliacion.CodigoEstablAdscripcion = null),
        (this.sisFiliacion.AfiliacionFecha = fecha(afiliacion[8])),
        (this.sisFiliacion.Paterno = afiliacion[2]),
        (this.sisFiliacion.Materno = afiliacion[3]),
        (this.sisFiliacion.Pnombre = afiliacion[4]),
        (this.sisFiliacion.Onombres = afiliacion[5]),
        (this.sisFiliacion.Genero = estado(afiliacion[10])),
        (this.sisFiliacion.Fnacimiento = fecha(afiliacion[9])),
        (this.sisFiliacion.IdDistritoDomicilio = parseInt(afiliacion[6])),
        (this.sisFiliacion.Estado = !estado(afiliacion[13])),
        (this.sisFiliacion.Fbaja = null),
        (this.sisFiliacion.DocumentoNumero = this.searchSisFil.docType === 3 ? null:afiliacion[1]),
        (this.sisFiliacion.MotivoBaja = null),
        (this.sisFiliacion.FBajaOK = null);
    },
    buscarSis() {
      axios
        .post("/api/sis/filiacion/buscarNroDocumento", this.searchSisFil)
        .then(({ data }) => {
          if (data.status == "200" && data.message === "OK") {
            this.clear();
            this.llenarDatos(data.asegurado);
          } else {
            this.clear();
            Toast.fire({
              icon: "warning",
              title: data.message,
            });
          }
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
          if (error.response.status == 422) {
            //console.log(errors);
            this.errors = error.response.data.errors;
          } else {
          }
          // console.log(error.config);
        });
    },
  },
};
</script>

<style></style>
