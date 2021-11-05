<template>
  <div class="footer">
    <hr width="100%" color="#7F807A"/>
    <div>
      <iframe
        class="mapa"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d599.7669139570751!2d-74.13685142375414!3d4.613778856517812!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f9eba1b73a7f7%3A0x18b5d13c42158ed!2sDobladora%20y%20Cortadora%20Santafe%20SAS!5e0!3m2!1ses!2sco!4v1624973612193!5m2!1ses!2sco"
        width="auto"
        height="280"
        style="border: 3"
        allowfullscreen=""
        loading="lazy"
      ></iframe>
      <b-card-group columns class="cards">
        <b-card class="ubi">
          <b-card-text>
            <p> <strong> Cra 69B #31-25 Sur  -  Barrio Carvajal. <br />Bogotá, Colombia. </strong></p>
            <hr color="#A6323B"/>
            <h6><strong>Encuentrenos en:</strong></h6>
            <h6>
              <b-icon icon="facebook" scale="1" variant="danger"></b-icon>
              <a id="links" target= "_blank" href="https://www.facebook.com/profile.php?id=100069716978736"> Facebook</a>
            </h6>
            <h6>
              <b-icon icon="instagram" scale="1" variant="danger"></b-icon>
              <a id="links" target= "_blank" href="https://www.instagram.com/dyc_santafe_sas/"> Instagram</a>
            </h6>
            <h6>
              <b-icon icon="chat-quote-fill" scale="1" variant="danger"></b-icon>
              Whatsapp
            </h6>
          </b-card-text>
        </b-card>

        <b-card class="ubi">
          <b-card-text>
            <h3><strong>Contactenos</strong></h3>

            <p> <strong> Número fijo 1:</strong> {{ num1 }}.</p>
            <p> <strong> Número fijo 2:</strong> {{ num2 }}.</p>
            <p> <strong> Fax:</strong> {{ fax }}.</p>
            <p> <strong> Número celular:</strong> {{ num3 }}.</p>
            <p> <strong> Correo electrónico:</strong> {{ correo }}</p>
          </b-card-text>
        </b-card>

        <b-card class="ubi">
          <b-card-text>
            <h4><strong>Horarios de Atención</strong></h4>
            <br />
            <p>{{ entresemana }}</p>
            <p>{{ findes }}</p>
            <p>{{ findes1 }}</p>
            <hr width="100%" color="#A6323B" />
            <p>{{servicios}}
            </p>
          </b-card-text>
        </b-card>
           </b-card-group>
               <p class="copyright"> {{copyright}}</p>
    </div>     
  </div>
</template>
<script>
export default {
  data() {
    return {
      num1: 2382016,
      num2: 2382015,
      fax: 2381998,
      num3: 3108672865,
      entresemana: "Lunes a Viernes de 7:30 am - 5:00 pm.",
      findes: "Día Sabado de 8:00 am - 1:00 pm. ",
      findes1: "El día Domingo no hay atención.",
      correo: " info@dobladorasantafe.com",
      servicios:"Servicio de Corte, Doblez, Punzonado,Oxicorte, Corte con plasma,"
      +"Rolado, Soldadura y Torno.",
      copyright:"Todos los derechos revservados a @Dobladora & Cortadora Santa Fé S.A.S",
    };
  },
};
</script>
<style>
#links{
  color:black;
  text-decoration-color: #A6323B;
}
a{
  text-decoration: none;
}
.copyright{
  font-size: 12px;
}
.cards {
  margin-top: 3px;
  margin-left: 3px;
  margin-right: 7px;
}
.cards .ubi {
  height: 280px;
  width: auto;
  font-size: 13px;
  border: solid 3px #BFBAB4;
}
.footer {
  margin-top: 3px;
  margin-right: 3px;
  margin-left: 3px;
}
.mapa {
  margin-top: 1px;
  margin-left: 6px;
  margin-right: 8px;
  float: left;
  border: solid 2px #A6323B;
  border-radius: 4px;
}
</style>