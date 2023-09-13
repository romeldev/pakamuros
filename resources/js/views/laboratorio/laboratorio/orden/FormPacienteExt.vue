<template>
  <v-row justify="center">
    <v-dialog v-model="modalState" persistent max-width="78rem">
      <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
        <v-tab>Particular(Boleta)</v-tab>
        <v-tab>Otros(Contingencia)</v-tab>
      </v-tabs>
      <v-tabs-items v-model="tab">
        <v-tab-item>
          <div class="row">
            <div class="col-lg-8">
              <v-card>
                <v-card-title> Formulario de paciente particular</v-card-title>
                <v-alert dense outlined type="warning">
                  <div style="display: block !important">
                    Este formulario se utiliza cuando es un paciente particular
                    el cual previamente<br />
                    <strong
                      >ah realizado en caja el respectivo pago por los exámenes
                      a realizar.</strong
                    >
                  </div>
                </v-alert>
                <v-card-text class="pb-0">
                  <div class="row">
                    <div class="col-md-6 col-lg-6">
                      <v-btn-toggle multiple>
                        <v-text-field
                          dense
                          hide-details
                          outlined
                          label="SERIE"
                          v-model="paciente.serie"
                        ></v-text-field>
                        <v-text-field
                          dense
                          hide-details
                          outlined
                          label="CORRELATIVO"
                          v-model="paciente.nro_doc"
                        ></v-text-field>
                      </v-btn-toggle>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <v-btn
                        color="primary"
                        @click="searchComprobante()"
                        :loading="loading_btn"
                        >BUSCAR COMPROBANTE</v-btn
                      >
                    </div>
                    <div class="col-md-12 py-0">
                      <v-alert dense outlined type="info">
                        <div style="display: block !important">
                          La búsqueda del comprobante retorna los datos de la
                          persona que realizó el pago<br />
                          <strong class="red--text"
                            >Si la búsqueda no retorna los datos del paciente, sobreescribirlos con los que
                            devolvió la búsqueda.</strong
                          >
                        </div>
                      </v-alert>
                    </div>
                    <div class="col-md-12">
                      <v-text-field
                        dense
                        hide-details
                        outlined
                        label="Apellidos y nombres del paciente particular"
                        v-model="paciente.ApellidosNombres"
                        clearable
                      ></v-text-field>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <v-switch
                        dense
                        hide-details
                        v-model="paciente.IdTipoSexo"
                        :label="`Sexo: ${
                          paciente.IdTipoSexo ? 'Hombre' : 'Mujer'
                        }`"
                      ></v-switch>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <v-text-field
                        outlined
                        hide-details
                        dense
                        type="date"
                        label="Fecha Nacimiento"
                        v-model="paciente.FechaNacimiento"
                      ></v-text-field>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <v-text-field
                        dense
                        hide-details
                        outlined
                        type="text"
                        label="N° Documento (Si no tiene N° de documento ingresar 0)"
                        clearable
                        v-model="paciente.NroDocumento"
                      ></v-text-field>
                    </div>
                    <div class="col-md-6 col-lg-6">
                      <v-text-field
                        dense
                        outlined
                        hide-details
                        label="N° Historia Clínica (Si no tiene historia ingresar 0)"
                        clearable
                        v-model="paciente.NroHistoriaClinica"
                      ></v-text-field>
                    </div>
                  </div>
                </v-card-text>
                <v-card-actions>
                  <v-btn color="error" text @click="close()">
                    Cerrar
                  </v-btn>
                  <v-spacer></v-spacer>
                  <v-btn color="primary" @click="addPaciente()">
                    Guardar
                  </v-btn>
                </v-card-actions>
              </v-card>
            </div>
            <div class="col-lg-4">
              <v-data-table
                dense
                :headers="RespHeaders"
                :items="detalles"
                :loading="loading_btn"
                loading-text="Cargando..."
                :footer-props="{
                  'items-per-page-options': [10],
                }"
                :items-per-page="10"
              ></v-data-table>
            </div>
          </div>
        </v-tab-item>
        <v-tab-item>
          <v-card>
            <v-card-title> Formulario de paciente externo </v-card-title>
            <v-alert dense outlined type="error">
              <div style="display: block !important">
                Este formulario solo debe ser utilizado si es que no se localizo
                al paciente después de buscarlo mediante todos los diferentes
                tipos de búsqueda. <br />
                <strong
                  >Los pacientes ingresados por esta opción serán monitorizados y
                  verificados.</strong
                >
              </div>
            </v-alert>
            <v-card-text class="pb-0">
              <div class="row">
                <div class="col-md-4 col-lg-4">
                  <v-text-field
                    dense
                    hide-details
                    outlined
                    label="Apellido Paterno"
                    v-model="apePat"
                  ></v-text-field>
                </div>
                <div class="col-md-4 col-lg-4">
                  <v-text-field
                    dense
                    hide-details
                    outlined
                    label="Apellido Materno"
                    v-model="apeMat"
                  ></v-text-field>
                </div>
                <div class="col-md-4 col-lg-4">
                  <v-text-field
                    outlined
                    hide-details
                    dense
                    label="Nombres"
                    v-model="nombre"
                  ></v-text-field>
                </div>
                <div class="col-md-6 col-lg-6">
                  <v-switch
                    dense
                    hide-details
                    v-model="paciente.IdTipoSexo"
                    :label="`Sexo: ${paciente.IdTipoSexo ? 'Hombre' : 'Mujer'}`"
                  ></v-switch>
                </div>
                <div class="col-md-6 col-lg-6">
                  <v-text-field
                    outlined
                    hide-details
                    dense
                    type="date"
                    label="Fecha Nacimiento"
                    v-model="paciente.FechaNacimiento"
                  ></v-text-field>
                </div>
                <div class="col-md-6 col-lg-6">
                  <v-text-field
                    dense
                    hide-details
                    outlined
                    label="N° Documento (Si no tiene N° de documento ingresar 0)"
                    v-model="paciente.NroDocumento"
                  ></v-text-field>
                </div>
                <div class="col-md-6 col-lg-6">
                  <v-text-field
                    dense
                    outlined
                    hide-details
                    label="N° Historia Clinica (Si no tiene historia ingresar 0)"
                    v-model="paciente.NroHistoriaClinica"
                  ></v-text-field>
                </div>
              </div>
            </v-card-text>
            <v-card-actions>
              <v-btn color="error"  @click="close()"> Cerrar </v-btn>
              <v-spacer></v-spacer>
              <v-btn color="primary" @click="addPaciente()"> Guardar </v-btn>
            </v-card-actions>
          </v-card>
        </v-tab-item>
      </v-tabs-items>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: ["showModal", "return"],
  data: () => ({
    tab: null,
    loading_btn: false,
    RespHeaders: [],
    paciente: new Form({
      IdPaciente: 0,
      ApellidosNombres: "",
      NroHistoriaClinica: "0",
      NroDocumento: 0,
      DireccionDomicilio: "NN",
      FechaNacimiento: "",
      IdTipoSexo: 1,
      TipoReferencia: "",
      serie: null,
      nro_doc: null,
      Edad: null
    }),
    detalles: [],
    nombre: "",
    apePat: "",
    apeMat: "",
  }),
  watch: {
    modalState(val) {
      if (val === true) {
        this.initialForm();
      }
    },
    tab(val) {
      if (val == 0) {
        this.paciente.reset();
        this.detalles = [];
        this.paciente.TipoReferencia = "N° Boleta";
      } else {
        this.paciente.reset();
      }
    },
  },
  computed: {
    modalState: {
      get() {
        return this.showModal;
        if (this.showModal) {
          this.initialForm();
        }
      },
      set(val) {
        this.$emit("update:showModal", val);
      },
    },
  },
  mounted() {},
  methods: {
    initialForm() {
      this.paciente.reset();
      this.detalles = [];
      this.RespHeaders = [{ text: `Examen`, value: "Nombre", sortable: false }];
      (this.nombre = ""), (this.apePat = ""), (this.apeMat = "");
    },
    searchComprobante() {
      this.loading_btn = true;
      axios
        .get(
          `/laboratorio/buscar/caja-comprobante?serie=${this.paciente.serie}&nro_doc=${this.paciente.nro_doc}`
        )
        .then(({ data }) => {
          console.log(data);
          if (data.comprobante.length > 0) {
            this.paciente.inner_assign(data.comprobante[0]);
            this.detalles = data.comprobante[0].detalles;
          } else {
            Toast.fire({
              icon: "warning",
              title:
                "No se encontraron examenes asociados a esta comprobante de pago",
            });
          }
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        })
        .finally(() => {
          this.loading_btn = false;
        });
    },
    addPaciente() {
      let full_name = `${this.apePat.trim()} ${this.apeMat.trim()} ${this.nombre.trim()}`;
      if (this.paciente.ApellidosNombres.length < 10) {
        this.paciente.ApellidosNombres = full_name;
      }
      this.paciente.IdTipoSexo = this.paciente.IdTipoSexo ? 1 : 2;
      if (
        this.paciente.ApellidosNombres.length == "" ||
        this.paciente.NroHistoriaClinica.length == "" ||
        this.paciente.NroDocumento.length == "" ||
        this.paciente.FechaNacimiento.length == ""
      ) {
        this.swalMessage("Hay campos sin completar", "error");
      } else {
        this.$emit("update:return", this.paciente);
        this.close();
      }
    },
    close() {
      this.modalState = false;
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
  },
};
</script>

<style>
</style>
