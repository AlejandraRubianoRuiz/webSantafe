<template>
  <div class="formulario">
    <h4>
      <strong> <p>C O N T A C T E N O S</p></strong>
    </h4>
   <hr color="#A6323B" />
    <p>{{ intro }}</p>
    <hr width="70%" color="#A6323B" />
    <form @submit="sendEmail" v-if="show">
      <b-form-group
        id="input-group-1"
        label="Nombre de la Empresa:"
        label-for="input-1"
      >
        <b-form-input
          id="input-1"
          type="text"
          name="company"
          v-model="company"
          placeholder="Ingrese el nombre de la empresa interesada en nuestros servicios y/o productos."
          required
        ></b-form-input>
      </b-form-group>

      <b-form-group
        id="input-group-2"
        label="Nombre de Contacto:"
        label-for="input-2"
      >
        <b-form-input
          id="input-2"
          type="text"
          name="name"
          v-model="name"
          placeholder="Ingrese el/los nombre(s) y apellido(s) de la persona de contacto."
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
          type="email"
          name="email"
          v-model="email"
          placeholder="Ingrese la dirección de correo electrónico de contacto."
          required
        ></b-form-input>
      </b-form-group>

      <b-form-group
        id="input-group-4"
        label="Teléfono de contacto:"
        label-for="input-4"
      >
        <b-form-input
          id="input-4"
          type="text"
          name="number"
          v-model="number"
          placeholder="Ingrese el número de contacto (celular)"
          required
        ></b-form-input>
      </b-form-group>
      <b-form-group
        id="input-group-4"
        label="Consulta, sugerencia o solicitud:"
        label-for="input-4"
      >
        <b-form-textarea
          id="input-4"
          type="textarea"
          v-model="message"
          name="message"
          placeholder="Por favor, escriba su mensaje a continuación..."
          required
        ></b-form-textarea>
      </b-form-group>
      <h6><i>~ Nosotros no compartiremos esta información con nadie mas. ~</i></h6>
      <table>
        <tr>
          <td>
            <b-button type="reset" variant="secondary"
              >Reestablecer
            </b-button>
          </td>
          <td>
            <b-button type="submit" variant="danger">Enviar</b-button>
          </td>
        </tr>
      </table>
    </form>
  </div>
</template>
<script>
import emailjs from "emailjs-com";
export default {
  data() {
    return {
      intro:
        "Queremos mantenernos en contacto con nuestros clientes, si está" +
        " interesado en recibir más información acerca de nuestros servicios y/o productos, escríbanos.",
      name: "",
      company: "",
      number: "",
      email: "",
      message: "",
      show: true,
    };
  },
  methods: {
    sendEmail(e) {
      e.preventDefault();
      try {
        emailjs.sendForm(
          "service_irkllrf",
          "template_962umgs",
          e.target,
          "user_aK4fQZoeKAsg1la1Ne55Z",
          {
            company: this.company,
            name: this.name,
            number: this.number,
            email: this.email,
            message: this.message,
          }
        );
      } catch (error) {
        console.log({ error });
      }
      // Reset form field
      this.company = "";
      this.name = "";
      this.email = "";
      this.number = "";
      this.message = "";
    },
  },
};
</script>
<style>
.form-input :hover{
background: blueviolet;
}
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