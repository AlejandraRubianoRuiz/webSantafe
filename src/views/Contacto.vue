<template>
  <div class="formulario">
    <h5>
      <strong> <p>~ CONTACTENOS ~</p></strong>
    </h5>
    <hr />
    <p>
      Queremos mantenernos en contacto con nuestros clientes, si está interesado
      en recibir más información de nuestros productos, escríbanos. Los campos
      marcados con asterisco son indispensables.
    </p>
    <b-form @submit="onSubmit" @reset="onReset" v-if="show">
      <b-form-group
        id="input-group-1"
        label="Nombre de la Empresa:"
        label-for="input-1"
      >
        <b-form-input
          id="input-1"
          v-model="form.empresa"
          type="text"
          placeholder="Ingrese el nombre de la empresa interesada en nuestros servicios"
          required
        ></b-form-input>
      </b-form-group>

      <b-form-group
        id="input-group-2"
        label="Nombre(s) y Apellido(s):"
        label-for="input-2"
      >
        <b-form-input
          id="input-2"
          v-model="form.name"
          type="text"
          placeholder="Ingrese su nombre completo"
          required
        ></b-form-input>
      </b-form-group>

      <b-form-group
        id="input-group-3"
        label="Dirección de correo electrónico:"
        label-for="input-3"
      >
        <b-form-input
          id="input-3"
          v-model="form.email"
          type="email"
          placeholder="Ingese su dirección de correo electrónico"
          required
        ></b-form-input>
      </b-form-group>

      <b-form-group
        id="input-group-4"
        label="Teléfono de contacto:"
        label-for="input-4"
        description="Nosotros no compartiremos tu información personal con nadie mas."
      >
        <b-form-input
          id="input-4"
          type="text"
          v-model="form.telefono"
          placeholder="Ingrese un numero de contacto (celular)"
          required
        ></b-form-input>
      </b-form-group>
      <b-form-group
        id="input-group-4"
        label="Consulta, sugerencia o solicitud:"
        label-for="input-4"
        description="Nosotros no compartiremos tu información personal con nadie mas."
      >
        <b-form-input
          id="input-4"
          type="text-area"
          v-model="form.msj"
          placeholder="Ingrese un numero de contacto (celular)"
          required
        ></b-form-input>
      </b-form-group>
      <table>
        <tr>
          <td>
            <b-button type="reset" variant="secondary">Reestablecer</b-button>
            <b-button type="submit" variant="danger">Enviar</b-button>
          </td>
        </tr>
      </table>
    </b-form>
    <b-card class="mt-3" header="Form Data Result">
      <pre class="m-0">{{ form }}</pre>
    </b-card>
  </div>
</template>
<script>
export default {
  data() {
    return {
      form: {
        name: "",
        empresa:"",
        email: "",
        msj:"",
      },
      show: true,
    };
  },
  methods: {
    onSubmit(event) {
      event.preventDefault();
      alert(JSON.stringify(this.form));
    },
    onReset(event) {
      event.preventDefault();
      // Reset our form values
      this.form.email = "";
      this.form.name = "";
      this.form.food = null;
      this.form.checked = [];
      // Trick to reset/clear native browser form validation state
      this.show = false;
      this.$nextTick(() => {
        this.show = true;
      });
    },
  },
};
</script>
<style>
.form-group {
  text-align: left;
}
.formulario {
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  font-size: 15px;
  margin-right: 50px;
  margin-left: 50px;
}
</style>