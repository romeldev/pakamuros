<template>
  <v-row justify="center">
    <v-dialog v-model="modalState" persistent max-width="700px">
      <v-card>
        <v-card-title> Formulario de paciente externo </v-card-title>
        <v-alert dense outlined type="error">
            <div style="display: block !important">
              Este formulario solo debe ser utilizado si es que no se localizo al
              paciente despues de buscarlo mediante todos los diferentes tipos de busqueda. <br />
              <strong
                >Los pacientes ingresados por esta opcion seran monitoreados y
                verificados.</strong
              >
            </div>
          </v-alert>
        <v-card-text class="pb-0">
          <v-row>
            <v-col cols="12">
              <v-text-field
                class="form-control my-0 py-0"
                label="Nombres"
                v-model="nombre"
              ></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-text-field
                class="form-control my-0 py-0"
                label="Apellido Paterno"
                v-model="apePat"
              ></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-text-field
                class="form-control my-0 py-0"
                label="Apellido Materno"
                v-model="apeMat"
              ></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-text-field
                class="form-control my-0 py-0"
                label="N° Documento (Si no tiene N° de documento ingresar 0)"
                v-model="paciente.NroDocumento"
              ></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-text-field
                class="form-control my-0 py-0"
                label="N° Historia Clinica (Si no tiene historia ingresar 0)"
                v-model="paciente.NroHistoriaClinica"
              ></v-text-field>
            </v-col>
            <v-col cols="12">
              <v-container class="px-0" fluid>
                <v-switch
                  v-model="paciente.IdTipoSexo"
                  :label="`Sexo: ${paciente.IdTipoSexo ? 'Hombre' : 'Mujer'}`"
                ></v-switch>
              </v-container>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-btn color="red darken-1" text @click="close()"> Cerrar </v-btn>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="addPaciente()">
            Guardar
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: ["showModal", "return"],
  data: () => ({
    paciente: {
      IdPaciente: 0,
      ApellidosNombres: "",
      NroHistoriaClinica: 0,
      NroDocumento: "",
      DireccionDomicilio: "NN",
      FechaNacimiento: "1985-07-20 00:00:00.000",
      IdTipoSexo: 1,
    },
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
  },
  computed: {
    modalState: {
      get() {
        return this.showModal;
      },
      set(val) {
        this.$emit("update:showModal", val);
      },
    },
  },
  mounted() {},
  methods: {
    initialForm() {
      this.paciente = {
        IdPaciente: 0,
        ApellidosNombres: "",
        NroHistoriaClinica: 0,
        NroDocumento: "",
        DireccionDomicilio: "NN",
        FechaNacimiento: new Date().toISOString().substr(0, 10),
        IdTipoSexo: 1,
      };
      (this.nombre = ""), (this.apePat = ""), (this.apeMat = "");
    },
    addPaciente() {
      let _vacios = 0;
      this.paciente.ApellidosNombres = `${this.apePat.trim()} ${this.apeMat.trim()} ${this.nombre.trim()}`;
      this.paciente.IdTipoSexo = this.paciente.IdTipoSexo ? 1 : 2;
      for (var key in this.paciente) {
        if (this.paciente[key] === "") {
          _vacios++;
        }
      }
      if (_vacios > 0) {
        this.swalMessage("Hay campos sin completar", "error");
      } else {
        this.$emit("update:return", this.paciente);
        this.close();
      }
    },
    close() {
      this.$emit("update:showModal", false);
      this.initialForm();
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
