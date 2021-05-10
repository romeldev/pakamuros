<template>
  <v-row justify="center">
    <v-dialog v-model="modalState" persistent fullscreen max-width="80vw">
      <v-card>
        <v-card-title class="py-1">
          {{ title }}
        </v-card-title>
        <v-card-text>
          <v-row>
            <v-col cols="9" class="pt-0 px-1">
              <fieldset>
                <legend>Datos de cabecera</legend>
                <v-row>
                  <v-col class="px-1 pt-1 pb-1 mt-1" cols="3">
                    <div class="input-group">
                      <span
                        class="input-group-text input-x-small"
                        style="width: 5rem !important"
                        >N° Movim:
                      </span>
                      <input
                        type="number"
                        disabled
                        style="width: 4rem !important"
                        class="form-control input-x-small"
                        v-model="cabecera.nro_movim"
                      />
                    </div>
                  </v-col>
                  <v-col class="px-1 pt-1 pb-1 mt-1" cols="3">
                    <div class="input-group">
                      <span
                        class="input-group-text input-x-small"
                        style="width: 5rem !important"
                        >Estado:
                      </span>
                      <input
                        type="text"
                        disabled
                        style="width: 6rem !important"
                        class="form-control input-x-small"
                        v-model="cabecera.estado"
                      />
                    </div>
                  </v-col>
                  <v-col class="px-1 pt-1 pb-1 mt-1" cols="3">
                    <div class="input-group">
                      <span
                        class="input-group-text input-x-small"
                        style="width: 5rem !important"
                        >Fech.Reg:
                      </span>
                      <input
                        type="datetime"
                        disabled
                        class="form-control input-x-small"
                        v-model="cabecera.fech_reg"
                      />
                    </div>
                  </v-col>
                  <v-col class="px-1 pt-1 pb-1 mt-1" cols="3">
                    <div class="input-group">
                      <span
                        class="input-group-text input-x-small"
                        style="width: 5rem !important"
                        >F. CPT:
                      </span>
                      <input
                        type="datetime"
                        class="form-control input-x-small"
                        v-model="cabecera.fech_cpt"
                      />
                    </div>
                  </v-col>
                </v-row>
                <v-row>
                  <v-col cols="12" class="pt-0 px-2">
                    <fieldset>
                      <legend
                        style="
                          display: flex !important;
                          justify-content: space-around !important;
                        "
                      >
                        <div class="form-check form-check-inline">
                          <input
                            type="radio"
                            class="form-check-input"
                            name="procedencia"
                            v-model="tab"
                            value="1"
                          />
                          <label
                            class="form-check-label"
                            for="flexCheckDefault"
                          >
                            Paciente (Con N° de cuenta)
                          </label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input
                            type="radio"
                            class="form-check-input"
                            name="procedencia"
                            v-model="tab"
                            value="0"
                          />
                          <label
                            class="form-check-label"
                            for="flexCheckDefault"
                          >
                            Externo (Con Boleta)
                          </label>
                        </div>
                      </legend>
                      <v-row v-if="tab == '1'">
                        <v-col class="mb-1 pb-1" cols="12">
                          <v-row>
                            <v-col cols="3" class="py-1 pl-2 pr-0">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 5rem !important"
                                  >N° Cuenta:
                                </span>
                                <input
                                  type="number"
                                  class="form-control input-x-small"
                                  v-model="search.nroCuenta"
                                  v-on:keyup.enter="
                                    atencionesSelecionarPorCuenta()
                                  "
                                />
                                <v-btn x-small fab id="btn-x-small">
                                  <v-icon>mdi-magnify</v-icon>
                                </v-btn>
                              </div>
                            </v-col>
                            <v-col cols="6" class="py-1 pl-1 pr-0">
                              <div class="input-group">
                                <input
                                  type="text"
                                  disabled
                                  class="form-control input-x-small"
                                  v-model="atencion.detalles"
                                />
                              </div>
                            </v-col>
                            <v-col cols="3" class="py-1 pl-2 pr-2">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 5rem !important"
                                  >N° Receta:
                                </span>
                                <input
                                  type="number"
                                  class="form-control input-x-small"
                                  v-model="search.nroReceta"
                                  v-on:keyup.enter="
                                    recetasConCabeceraYdetalleSoloCpt()
                                  "
                                />
                                <v-btn x-small fab id="btn-x-small">
                                  <v-icon>mdi-magnify</v-icon>
                                </v-btn>
                              </div>
                            </v-col>
                          </v-row>
                          <v-row>
                            <v-col class="py-1 pl-2 pr-0" cols="9">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 7rem !important"
                                  >Procedencia:
                                </span>
                                <input
                                  type="text"
                                  disabled
                                  style="width: 7rem !important"
                                  class="form-control input-x-small"
                                  v-model="atencion.servicio.Nombre"
                                />
                                <select
                                  class="form-select form-control input-x-small"
                                  style="width: 4rem !important"
                                  id="inputGroupSelectPac"
                                  v-model="atencion.IdFormaPago"
                                >
                                  <option
                                    v-for="(
                                      tipFinFarm, i_tff
                                    ) in entriesTipFinFarm"
                                    :key="i_tff"
                                    disabled
                                    :value="tipFinFarm.IdTipoFinanciamiento"
                                  >
                                    {{ tipFinFarm.Descripcion }}
                                  </option>
                                </select>
                              </div>
                            </v-col>
                            <v-col class="py-1 pl-2 pr-0" cols="3">
                              <div class="form-check form-check-inline">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  name="procedencia"
                                  v-model="chkOpciones.IAFANoCubre"
                                />
                                <label
                                  class="form-check-label"
                                  for="flexCheckDefault"
                                >
                                  IAFA NO CUBRE
                                </label>
                              </div>
                            </v-col>
                          </v-row>
                          <v-row>
                            <v-col cols="6" class="py-1 pl-2 pr-2">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 7rem !important"
                                  >Fte.Finan/IAFA:
                                </span>
                                <input
                                  type="text"
                                  disabled
                                  class="form-control input-x-small"
                                  v-model="atencion.dFuenteFinanciamiento"
                                />
                              </div>
                            </v-col>
                            <v-col cols="3" class="py-1 pl-2 pr-2">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 7rem !important"
                                  >N° Cita:
                                </span>
                                <input
                                  type="number"
                                  class="form-control input-x-small"
                                />
                              </div>
                            </v-col>
                          </v-row>
                        </v-col>
                      </v-row>
                      <v-row v-if="tab == '0'">
                        <v-col class="mb-1 pb-1" cols="12">
                          <v-row>
                            <v-col cols="4" class="py-1 pl-2 pr-0">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 5rem !important"
                                  >N° Boleta:
                                </span>
                                <input
                                  type="text"
                                  class="form-control input-x-small"
                                  v-model="search.serie"
                                />
                                <input
                                  type="number"
                                  class="form-control input-x-small"
                                  v-model="search.correlativo"
                                  style="width: 3rem !important"
                                  v-on:keyup.enter="comprobantePorNroSerie()"
                                />
                              </div>
                            </v-col>
                            <v-col cols="5" class="py-1 pl-1 pr-0"> </v-col>
                            <v-col cols="3" class="py-1 pl-2 pr-2">
                              <div class="input-group">
                                <span
                                  class="input-group-text input-x-small"
                                  style="width: 5rem !important"
                                  >N° Orden:
                                </span>
                                <input
                                  type="number"
                                  class="form-control input-x-small"
                                  disabled
                                  v-model="entriesComprobante.idOrdenPago"
                                />
                              </div>
                            </v-col>
                          </v-row>
                        </v-col>
                      </v-row>
                      <!--Permanente-->
                      <v-row>
                        <v-col cols="6" class="py-1 pl-2 pr-2">
                          <div class="input-group">
                            <span
                              class="input-group-text input-x-small"
                              style="width: 7rem !important"
                              >Registra Orden:
                            </span>
                            <select
                              class="form-select form-control input-x-small"
                              style="width: 4rem !important"
                              id="inputGroupSelectPac"
                              v-model="orden.regOrden"
                            >
                              <option
                                v-for="(
                                  regOrden, i_ro
                                ) in entriesRegistranOrden"
                                :key="i_ro"
                                :value="regOrden.IdEmpleado"
                              >
                                {{ regOrden.ApNom }}
                              </option>
                            </select>
                          </div>
                        </v-col>
                      </v-row>
                      <v-row>
                        <v-col cols="6" class="pt-1 pb-3 pl-2 pr-2">
                          <div class="input-group">
                            <span
                              class="input-group-text input-x-small"
                              style="width: 7rem !important"
                              >Medico Solicita:
                            </span>
                            <select
                              class="form-select form-control input-x-small"
                              style="width: 4rem !important"
                              id="inputGroupSelectPac"
                              v-model="medicoSolitaSelected"
                            >
                              <option
                                v-for="(
                                  medSolic, i_ms
                                ) in entriesMedicosSolicita"
                                :key="i_ms"
                                :value="medSolic"
                              >
                                {{ medSolic.ApNom }}
                              </option>
                            </select>
                          </div>
                        </v-col>
                        <v-col cols="3" class="pt-1 pb-3 pl-2 pr-2">
                          <div class="input-group">
                            <span
                              class="input-group-text input-x-small"
                              style="width: 7rem !important"
                              >N° Colegiatura:
                            </span>
                            <input
                              type="text"
                              disabled
                              class="form-control input-x-small"
                              v-model="medicoSolitaSelected.Colegiatura"
                            />
                          </div>
                        </v-col>
                      </v-row>
                    </fieldset>
                  </v-col>
                </v-row>
              </fieldset>
            </v-col>
            <v-col cols="3" class="pt-0 pb-1 px-1">
              <fieldset>
                <legend class="pb-0 mb-0">Datos del paciente</legend>
                <div class="input-group">
                  <span class="input-group-text input-x-small">N° H.C: </span>
                  <input
                    type="number"
                    disabled
                    class="form-control input-x-small"
                    v-model="datosPaciente.NroHistoriaClinica"
                  />
                  <select
                    class="form-select form-control input-x-small"
                    style="width: 4rem !important"
                    id="inputGroupSelectPac"
                    v-model="datosPaciente.IdTipoNumeracion"
                  >
                    <option
                      disabled
                      v-for="(
                        tipNumHis, i_tnh
                      ) in entriesTiposNumeracionHistoria"
                      :key="i_tnh"
                      :value="tipNumHis.IdTipoNumeracion"
                    >
                      {{ tipNumHis.DescripcionLarga }}
                    </option>
                  </select>
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 8rem !important"
                    >Apellido Paterno:
                  </span>
                  <input
                    type="text"
                    style="width: 8rem !important"
                    class="form-control input-x-small"
                    v-model="datosPaciente.ApellidoPaterno"
                  />
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 8rem !important"
                    >Apellido Materno:
                  </span>
                  <input
                    type="text"
                    style="width: 8rem !important"
                    class="form-control input-x-small"
                    v-model="datosPaciente.ApellidoMaterno"
                  />
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 8rem !important"
                    >Primer Nombre:
                  </span>
                  <input
                    type="text"
                    style="width: 8rem !important"
                    class="form-control input-x-small"
                    v-model="datosPaciente.PrimerNombre"
                  />
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 8rem !important"
                    >Segundo Nombre:
                  </span>
                  <input
                    type="text"
                    style="width: 8rem !important"
                    class="form-control input-x-small"
                    v-model="datosPaciente.SegundoNombre"
                  />
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 8rem !important"
                    >Sexo:</span
                  >
                  <select
                    class="form-select form-control input-x-small"
                    id="inputGroupSelectPac"
                    v-model="datosPaciente.IdTipoSexo"
                  >
                    <option disabled selected>Seleccione sexo...</option>
                    <option disabled value="1">Masculino</option>
                    <option disabled value="2">Femenino</option>
                  </select>
                </div>
                <div class="input-group mt-1">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 7rem !important"
                    >F.Nacimiento:
                  </span>
                  <input
                    type="date"
                    id="dateOfPadding"
                    class="form-control input-x-small"
                    v-model="datosPaciente.FechaNacimiento"
                  />
                  <input
                    type="time"
                    id="timeOfPadding"
                    v-model="datosPaciente.HoraNac"
                    class="form-control input-x-small"
                  />
                </div>
                <div class="input-group mt-1" style="width: 8rem !important">
                  <span
                    class="input-group-text input-x-small"
                    style="width: 5rem !important"
                    >Edad:
                  </span>
                  <input
                    type="text"
                    disabled
                    class="form-control input-x-small"
                    v-model="datosPaciente.Edad"
                  />
                </div>
              </fieldset>
            </v-col>
          </v-row>
          <v-row>
            <v-col cols="2" class="pt-0 pb-1 px-1">
              <div class="input-group">
                <span
                  class="input-group-text input-x-small"
                  style="width: 5rem !important"
                  >FUM:
                </span>
                <input
                  type="date"
                  id="dateOfPadding"
                  disabled
                  class="form-control input-x-small"
                  v-model="cabecera.fech_reg"
                />
              </div>
            </v-col>
            <v-col cols="2" class="pt-0 pb-1 px-1">
              <div class="input-group">
                <span
                  class="input-group-text input-x-small"
                  style="width: 7rem !important"
                  >EG:
                </span>
                <input
                  type="text"
                  class="form-control input-x-small"
                  v-model="cabecera.estado"
                />
              </div>
            </v-col>
          </v-row>
          <v-row>
            <v-col class="pt-0 px-1">
              <fieldset>
                <legend>Registro de Pruebas</legend>
                <v-row>
                  <v-col cols="3" class="pt-0 px-1">
                    <div class="input-group">
                      <v-autocomplete
                        dense
                        solo
                        hide-details
                        single-line
                        label="Seleccione prueba"
                        id="autocomplete"
                        v-model="pruebaSelected"
                        :items="pruebasItems"
                        item-value="IdProducto"
                        item-text="Nombre"
                        return-object
                        clearable
                      >
                      </v-autocomplete>
                    </div>
                  </v-col>
                  <v-col cols="2" class="pt-0 px-1">
                    <div class="input-group">
                      <span
                        class="input-group-text"
                        style="width: 7rem !important"
                        >Cantidad:
                      </span>
                      <input
                        type="number"
                        min="1"
                        class="form-control"
                        v-model="pruebaSelected.Cantidad"
                      />
                    </div>
                  </v-col>
                  <v-col cols="2" class="pt-0 px-1">
                    <div class="input-group">
                      <span
                        class="input-group-text"
                        style="width: 7rem !important"
                        >Precio UNI.:
                      </span>
                      <input
                        type="number"
                        disabled
                        class="form-control"
                        v-model="pruebaSelected.PrecioUnitario"
                      />
                    </div>
                  </v-col>
                  <v-col cols="2" class="pt-0 px-1">
                    <div class="input-group">
                      <span
                        class="input-group-text"
                        style="width: 7rem !important"
                        >Sub-Total:
                      </span>
                      <input
                        type="number"
                        disabled
                        class="form-control"
                        v-model="subTotalPrueba"
                      />
                    </div>
                  </v-col>
                  <v-col cols="3" class="pt-0 px-1">
                    <div class="input-group">
                      <span
                        class="input-group-text"
                        style="width: 7rem !important"
                        >Observación:
                      </span>
                      <textarea
                        rows="1"
                        class="form-control"
                        v-model="pruebaSelected.Observacion"
                      />
                      <v-btn
                        x-small
                        fab
                        color="primary"
                        class="ml-2"
                        :disabled="!pruebaSelected.IdProducto"
                        @click="addDetalleFacOrden"
                      >
                        <v-icon>mdi-plus</v-icon>
                      </v-btn>
                    </div>
                  </v-col>
                </v-row>
              </fieldset>
            </v-col>
          </v-row>
          <v-row>
            <v-col class="pt-0 mt-0">
              <div class="scroll">
                <table class="table">
                  <thead>
                    <tr>
                      <th width="5%">Codigo</th>
                      <th>Descripción</th>
                      <th width="5%">Cantidad</th>
                      <th width="5%">P.U.(S/.)</th>
                      <th width="5%">Sub Total</th>
                      <th width="10%">Resultado Automatico</th>
                      <th width="25%">Obs. Receta</th>
                      <th width="3%"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(detFactOrden, i_dfo) in detalleFacOrden"
                      :key="i_dfo"
                    >
                      <td>{{ detFactOrden.Codigo }}</td>
                      <td>{{ detFactOrden.Nombre }}</td>
                      <td>{{ detFactOrden.Cantidad }}</td>
                      <td>S/. {{ parseFloat(detFactOrden.PrecioUnitario) }}</td>
                      <td>S/. {{ detFactOrden.SubTotal }}</td>
                      <td>
                        <input
                          type="checkbox"
                          disabled
                          :checked="
                            detFactOrden.ResultadoAutomatico == 0 ? false : true
                          "
                          class="blue--color"
                        />
                      </td>
                      <td>{{ detFactOrden.Observacion }}</td>
                      <td>
                        <v-btn
                          x-small
                          fab
                          id="btn-x-small"
                          class="error"
                          @click="removeDetalleFacOrden(detFactOrden)"
                        >
                          <v-icon>mdi-minus</v-icon>
                        </v-btn>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions class="justify-center">
          <v-btn color="primary" @click="saveOrden()"> ACEPTAR </v-btn>
          <v-btn color="error" @click="close()"> CANCELAR </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  name: "FormPatologiaClinica",
  props: {
    showModal: { type: Boolean, default: false },
    action: { type: String },
    ordenSelected: { type: Object / Array, default: {} },
    boletaSelected: { type: Object / Array, default: {} },
    return: { type: Object / Array, default: [] },
  },
  data: () => ({
    tab: "1",
    cabecera: {
      nro_movim: "",
      estado: "Registrado",
      fech_reg: new Date()
        .toLocaleString("en-GB", { timeZone: "America/Lima" })
        .substr(0, 10),
      fech_cpt: `${new Date()
        .toLocaleString("en-GB", { timeZone: "America/Lima" })
        .substr(0, 17)
        .replace(",", "")}`,
    },
    orden: {
      IdMovimiento: null,
      IdOrden: null,
      IdPaciente: null,
      FechaCreacion: null,
      IdCuentaAtencion: null,
      nroHistoriaClinica: null,
      ApellidoPaterno: null,
      ApellidoMaterno: null,
      regOrden: null,
      IdMedicoIngreso: null,
    },
    entriesPaciente: {
      NroHistoriaClinica: "",
      IdTipoNumeracion: "",
      ApellidoPaterno: "",
      ApellidoMaterno: "",
      PrimerNombre: "",
      SegundoNombre: "",
      IdTipoSexo: "Seleccione sexo...",
      FechaNacimiento: "",
      HoraNac: "",
      Edad: "",
    },
    detalleFacOrden: [],
    entriesPruebas: [],
    entriesTipFinFarm: [],
    entriesMedicosSolicita: [],
    entriesRegistranOrden: [],
    entriesTiposNumeracionHistoria: [],
    entriesRecetas: [],
    entriesAtencion: {
      IdFormaPago: "",
      servicio: {},
      dFuenteFinanciamiento: "",
      IdMedicoIngreso: "",
      medico_detalles: "",
    },
    entriesComprobante: {
      idOrdenPago: "",
      RazonSocial: "",
      IdPaciente: "",
      IdCuentaAtencion: "",
    },
    pruebaSelected: {},
    search: {
      nroCuenta: "",
      serie: "",
      correlativo: "",
      nroReceta: "",
    },
    chkOpciones: {
      IAFANoCubre: false,
      tieneCuenta: true,
    },
    medicoSolitaSelected: {
      idEmpleado: "",
      ApNom: "",
      Colegiatura: "",
    },
  }),
  watch: {
    "entriesComprobante.IdCuentaAtencion": {
      handler: function (val, oldVal) {
        if (val) {
          this.search.nroCuenta = val;
          this.atencionesSelecionarPorCuenta();
        } else {
          let _rs = this.entriesComprobante.RazonSocial.split(" ");
          this.entriesPaciente.ApellidoPaterno = _rs[0] ? _rs[0] : "";
          this.entriesPaciente.ApellidoMaterno = _rs[1] ? _rs[1] : "";
          this.entriesPaciente.PrimerNombre = _rs[2] ? _rs[2] : "";
          this.entriesPaciente.SegundoNombre = _rs[3] ? _rs[3] : "";
        }
      },
    },
    "entriesAtencion.IdPaciente": {
      handler: function (val, oldVal) {
        if (val) {
          this.searcPacientePorId(val);
        }
      },
    },
    "entriesRecetas.idCuentaAtencion": {
      handler: function (val, oldVal) {
        if (val) {
          this.search.nroCuenta = val;
          this.atencionesSelecionarPorCuenta();
        }
      },
    },
    "atencion.IdEmpleado": {
      handler: function (val, oldVal) {
        if (val) {
          let index = this.entriesMedicosSolicita.findIndex(
            (element) => element.idEmpleado == val
          );
          Object.assign(
            this.medicoSolitaSelected,
            this.entriesMedicosSolicita[index]
          );
        }
      },
    },
  },
  computed: {
    title() {
      switch (this.action) {
        case "edit":
          return "Modificar Órdenes Anatomía Patologica";
        case "search":
          return "Consultar Órdenes Anatomía Patologica";
        default:
          return "Agregar Órdenes Anatomía Patologica";
      }
    },
    modalState: {
      get() {
        return this.showModal;
      },
      set(val) {
        this.$emit("update:showModal", val);
      },
    },
    subTotalPrueba() {
      let price = 0;
      if (this.pruebaSelected.IdProducto) {
        price =
          parseFloat(this.pruebaSelected.Cantidad) *
          parseFloat(this.pruebaSelected.PrecioUnitario);
      }
      return price;
    },
    pruebasItems() {
      return this.entriesPruebas.map((entry) => {
        const Nombre = `${entry.Codigo}-${entry.Nombre}`;
        return Object.assign({}, entry, { Nombre });
      });
    },
    atencion() {
      let detalles = ``;
      let {
        FechaIngreso = "",
        dTipoServicio = "",
        estadoCta = "",
        IdFormaPago = "",
        IdEmpleado = "",
      } = this.entriesAtencion;
      FechaIngreso =
        FechaIngreso.length > 9
          ? new Date(FechaIngreso)
              .toLocaleString("en-GB", { timeZone: "America/Lima" })
              .substr(0, 10)
          : "";
      if (FechaIngreso.length > 9) {
        detalles = `F.Ing: ${FechaIngreso} - ${dTipoServicio} - (Est: ${estadoCta})`;
      }
      this.orden.IdMedicoIngreso = IdEmpleado;
      IdFormaPago = this.chkOpciones.IAFANoCubre ? 1 : IdFormaPago;
      return Object.assign({}, this.entriesAtencion, { detalles, IdFormaPago });
    },
    datosPaciente() {
      let { FechaNacimiento = "" } = this.entriesPaciente;
      let HoraNac = FechaNacimiento.substr(11, 16);
      FechaNacimiento = FechaNacimiento.substr(0, 10);
      return Object.assign({}, this.entriesPaciente, {
        FechaNacimiento,
        HoraNac,
      });
    },
  },
  mounted() {},
  created() {
    this.getPruebasSelect();
    this.getTiposFinanciamientoFarmacia();
    this.getRegistranOrden();
    this.getMedicosSolita();
    this.getTiposNumeracionHistoria();
  },
  methods: {
    getPruebasSelect() {
      this.loading = true;
      axios
        .post(`/api/laboratorio/anato-patologica/listar-pruebas-select`, {
          param: this.search,
        })
        .then(({ data }) => {
          this.entriesPruebas = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getTiposFinanciamientoFarmacia() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/listar-tipos-financiamiento-farmacia`
        )
        .then(({ data }) => {
          this.entriesTipFinFarm = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getRegistranOrden() {
      this.loading = true;
      axios
        .post(`/api/laboratorio/anato-patologica/listar-registran-orden`)
        .then(({ data }) => {
          this.entriesRegistranOrden = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getMedicosSolita() {
      this.loading = true;
      axios
        .post(`/api/laboratorio/anato-patologica/listar-medico-solicita`)
        .then(({ data }) => {
          this.entriesMedicosSolicita = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getTiposNumeracionHistoria() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/listar-tipos-numeracion-historia`
        )
        .then(({ data }) => {
          this.entriesTiposNumeracionHistoria = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    searcPacientePorId(idPaciente) {
      this.loading = true;
      axios
        .post(`/api/laboratorio/anato-patologica/buscar-paciente-por-id`, {
          param: { idPaciente: idPaciente },
        })
        .then(({ data }) => {
          this.entriesPaciente = data.resultado;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    atencionesSelecionarPorCuenta() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/atenciones-selecionar-por-cuenta`,
          {
            param: this.search,
          }
        )
        .then(({ data }) => {
          if (data.resultado.length > 0) {
            this.entriesAtencion = data.resultado[0];
            //Object.assign(this.entriesAtencion, data.resultado[0]);
          }
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    comprobantePorNroSerie() {
      this.loading = true;
      axios
        .post(
          `/api/laboratorio/anato-patologica/buscar-comprobantes-por-nro-serie`,
          {
            param: this.search,
          }
        )
        .then(({ data }) => {
          if (data.resultado.length > 0) {
            this.entriesComprobante = data.resultado[0];
          }
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    recetasConCabeceraYdetalleSoloCpt() {
      this.loading = true;
      axios
        .post(`/api/laboratorio/anato-patologica/buscar-detalles-recetas`, {
          param: this.search,
        })
        .then(({ data }) => {
          if (data.resultado.length > 0) {
            this.entriesRecetas = data.resultado[0];
          }
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    addDetalleFacOrden() {
      let foundIndex = null;
      foundIndex = this.detalleFacOrden.findIndex(
        (x) => x.IdProducto === this.pruebaSelected.IdProducto
      );
      if (foundIndex === -1 && this.pruebaSelected.IdProducto) {
        this.pruebaSelected.SubTotal = this.subTotalPrueba;
        var _temp = {};
        let { Nombre } = this.pruebaSelected;
        Nombre = Nombre.split("-");
        Nombre = Nombre[1];
        Object.assign(_temp, this.pruebaSelected, { Nombre });
        this.detalleFacOrden.unshift(_temp);
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          message: "Esta prueba ya se encuentra registrada",
        });
      }
      this.pruebaSelected = {};
    },
    removeDetalleFacOrden({ IdProducto }) {
      let foundIndex = null;
      foundIndex = this.detalleFacOrden.findIndex(
        (x) => x.IdProducto === IdProducto
      );
      this.detalleFacOrden.splice(foundIndex, 1);
    },
    saveOrden() {
      this.loading = true;
      let id = this.$store.getters.GET_USER_ID;
      let param = { param: { IdUsuario: id } };
      axios
        .post(`/api/laboratorio/anato-patologica/registrar-orden`, param)
        .then(({ data }) => {
          console.log(data);
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
          } else {
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    clearFormDetalleFacOrden() {},
    save() {},
    close() {
      this.$emit("update:showModal", false);
    },
  },
};
</script>


<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 1px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
  height: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
tr > td {
  font-size: 0.7rem !important;
}
tr > th {
  font-size: 0.7rem !important;
}
div.scroll {
  margin: 4px, 4px;
  padding: 4px;
  height: 20vh;
  overflow-x: hidden;
  overflow-y: auto;
  text-align: justify;
}
.input-x-small {
  height: 1.5rem !important;
  font-size: 0.8rem !important;
}
.table th,
.table td {
  padding: 0rem;
}
#inputGroupSelectPac {
  padding: 0;
}
#dateOfPadding {
  padding: 0px 1px 0px 1px;
}
#timeOfPadding {
  padding: 0px 1px 0px 1px;
}
#btn-x-small {
  width: 1.5rem;
  height: 1.5rem;
}
#autocomplete {
  height: 1.5rem;
}
</style>
