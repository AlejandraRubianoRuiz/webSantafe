<template>
  <div>
    <Carousel />
    <div>
      <b-card-group deck id="cardGroup">
        <b-card
        class="card1"
          :img-src="require('@/assets/empresa.jpg')"
          img-height="180px"
          img-width="auto"
          img-alt="Image"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Misión</p></strong>{{ mision }}
            <hr color="#A6323B" />
            <strong id="sub_Title"><p>Visión</p></strong>{{ vision }}
          </b-card-text>
        </b-card>

        <b-card
          :img-src="require('@/assets/servicios.jpg')"
          class="card2"
          img-height="180px"
          img-width="auto"
          img-alt="Image"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Servicios</p></strong>{{ servicios }}
            <br />{{ servicios2 }}<br />
            <hr color="#A6323B" />
            <b-button variant="danger" class="btn"
              ><router-link to="/Servicios">Conoce Más</router-link></b-button
            >
          </b-card-text>
        </b-card>

        <b-card
          :img-src="require('@/assets/estrategia.jpg')"
          class="card1"
          img-alt="Image"
          img-height="180px"
          img-width="auto"
          img-top
        >
          <b-card-text>
            <strong id="sub_Title"><p>Estrategia Empresarial</p></strong>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit,
            commodi molestias. Repudiandae impedit voluptatibus est, similique,
            consequatur illum odio, voluptatem quidem sequi neque cupiditate ad
            beatae nihil itaque nisi enim. Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Corporis labore officia quibusdam
            quaerat temporibus deleniti numquam unde voluptatem eos, animi optio
            nostrum ea voluptas nulla harum a saepe repellat dolorem.
            <br />
            <hr color="#A6323B" />
            <b-button variant="danger" class="btn"
              ><router-link to="/Nosotros">Nosotros</router-link></b-button
            >
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
  </div>
</template>
<script>
import Carousel from "@/components/Carousel.vue";
export default {
  components: {
    Carousel,
  },
  data() {
    return {
      mision:
        "Dobladora y Cortadora Santafe Ltda, empresa dedicada a la prestacion de servicios y" +
        " venta de productos de ferreteria, tiene el objetivo de mejorar continuamente sus procesos y" +
        " mantener la calidad de sus productos y servicios, para lograr un crecimiento sostenible en el " +
        "tiempo que beneficie a todas sus partes interesadas.",
      vision:
        " Ser una empresa competitiva y rentable con procesos eficaces que generen satisfaccion" +
        "a sus clientes, funcionarios y accionistas con responsabilidad social y sin afectar el medio ambiente.",
      servicios:
        "Ofrecemos servicio de corte y doblez sobre lámina metálica hasta 3/8” de espesor." +
        "Rolado (curvado) de lámina metálica hasta 5/8”¨de espesor, así como también sobre tubos," +
        "platinas y ángulos. Abombado y pestañado de tapas para tanques, oxicorte hasta 4” de espesor y " +
        "corte con plasma en mesa CNC hasta 12mm de espesor. Punzonado hasta 22mm de espesor, corte de ángulo, " +
        "platina, varilla y placas en cizalla múltiple.",
      servicios2:
        "Tenemos para entrega inmediata láminas metálicas en HR, CR, inoxidable, galvanizado y " +
        "alfajor; vigas IPE, HEA, HEB; canales UPN, placas en HR de 1/2” hasta 4” de espesor; discos de " +
        "corte, soldaduras MIG y electrodo, ángulos, platinas, varillas y tubería en general.",
    };
  },
};
</script>
<style>
#sub_Title {
  font-size: 17px;
}
#cardGroup {
  margin-left: 10px;
  margin-right: 10px;
  font-size: 13px;
}
.card1{
  border: solid 1.5px #545456;
}
.card2{
  border: solid 1.5px #A6323B ;
}
#cardGroup a {
  text-decoration: none;
  color: white;
}
.btn {
  font-size: 12px;
  text-decoration: none;
}
</style>