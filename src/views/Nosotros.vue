<template>
  <div>
    <b-card
      id="historia"
      class="card"
      border-variant="dark"
      header="Historia"
      header-bg-variant="danger"
      header-text-variant="light"
      align="center"
    >
      <b-card-text>
        <p>{{ historia1 }}</p>
        <p>{{ historia2 }}</p>
        <p>{{ historia3 }}</p>
      </b-card-text>
    </b-card>
    <div>
      <b-card-group deck class="estrategia">
        <b-card
          overlay
          :img-src="require('@/assets/obj_emp.jpg')"
          img-alt="Card Image"
          text-variant="black"
          title="Objetivos Empresariales"
          sub-title="~ Estrategia Empresarial ~"
        >
          <b-card-text>
            <ul type="square">
              <li>{{ obj1 }}</li>
              <li>{{ obj2 }}</li>
              <li>{{ obj3 }}</li>
              <li>{{ obj4 }}</li>
              <li>{{ obj5 }}</li>
            </ul>
          </b-card-text>
        </b-card>

        <b-card
          overlay
          :img-src="require('@/assets/prin_fund.jpg')"
          img-alt="Card Image"
          text-variant="black"
          title="Principios Fundamentales"
          sub-title="~ Estrategia Empresarial ~"
        >
          <b-card-text>
            <ul type="circle">
              <li><strong>Tabrajo en Equipo: </strong>{{ pcp1 }}</li>
              <li><strong>Mejora Continua: </strong>{{ pcp2 }}</li>
              <li><strong>Autocuidado: </strong>{{ pcp3 }}</li>
              <li><strong>Orden y Aseo:</strong>{{ pcp4 }}</li>
            </ul>
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
    <div>
      <b-card-group deck class="estrategia">
        <b-card
          overlay
          :img-src="require('@/assets/calidad.jpg')"
          img-alt="Card Image"
          text-variant="black"
          title="Política de Calidad"
          sub-title="~ Estrategia Empresarial ~"
        >
          <b-card-text>
            <p class="overflow-visible">{{ p_calidad }}</p>
            <strong><p>Objetivos de Calidad</p></strong>
            <ul type="circle">
              <li>{{ objC1 }}</li>
              <li>{{ objC2 }}</li>
              <li>{{ objC3 }}</li>
            </ul>
          </b-card-text>
        </b-card>

        <b-card
          class="cardAmb"
          overlay
          :img-src="require('@/assets/ambiente.jpg')"
          img-alt="Card Image"
          text-variant="black"
          title="Seguridada & Medio Ambiente"
          sub-title="~ Estrategia Empresarial ~"
        >
          <b-card-text>
            <p>{{ p_SeguridadyMedioAm }}</p>
            <p><strong>Objetivos Específicos</strong></p>
            <ul type="square">
              <li>{{ objES2 }}</li>
              <li>{{ objES3 }}</li>
              <li>{{ objES4 }}</li>
              <li>{{ objES5 }}</li>
            </ul>
          </b-card-text>
        </b-card>
      </b-card-group>
    </div>
  </div>
</template>
<script>
export default {
  data() {
    return {
      historia1:
        "En el año 1988 se fundó la Industria de Cortes y Dobleces Santafe Ltda, en la ciudad de Bogotá," +
        " dando respuesta a la creciente demanda de servicios de corte y doblez de láminas metálicas para la industria " +
        "en general. Posteriormente, la empresa cambió de razón social y adoptó el nombre actual de DOBLADORA Y CORTADORA" +
        " SANTAFE SAS.",
      historia2:
        " Desde su inicio la empresa se ha dedicado a prestar servicio de corte, doblez, rolado, punzonado y " +
        "oxicorte sobre láminas metálicas de diferentes tipos y espesor. Nuestra planta de producción está ubicada en la zona " +
        "sur-occidental de Bogotá al igual que las oficinas administrativas. Los procesos de producción se desarrollan en maquinas " +
        "hidráulicas con visualización digital para asegurar la calidad del servicio.",
      historia3:
        "Hoy en día contamos con una estructura organizacional de 10 personas y más de 20 años de experiencia en el sector" +
        " ferretero. En el año 2011 la empresa fue adquirida por un grupo de industriales de amplia trayectoria con los objetivos " +
        "claros de generar crecimiento, asegurar la conformidad del producto, ampliar la gama de servicios y cumplir los requisitos " +
        "acordados con el cliente.",
      obj1: "Gestionar nuevos clientes en los sectores de transporte, construccion,eléctrico, petrolero, minero e infraestructura.",
      obj2: "Mantener la rentabilidad y el crecimiento continuo.",
      obj3: "Desarrollar nuevos herramentales y procesos.",
      obj4: "Adquirir maquinaria para prestar nuevos servicios.",
      obj5: "Implementar y certificar el sistema de gestion de calidad bajo la norma ISO-9001",
      pcp1: "Comprendemos la importancia de la comunicación permanente para tomar las mejores decisiones.",
      pcp2: "Somos personas comprometidas con hacer las cosas cada vez mejor.",
      pcp3: "Realizamos operaciones productivas sin correr riesgos y protegiendo nuestra integridad física.",
      pcp4: "Mantenemos organizada y limpia la empresa para facilitar nuestra labor.",
      p_calidad:
        "Dobladora y cortadora santafe S.A.S, empresa dedicada a la prestacion de servicios y venta de productos de ferreteria," +
        " adquiere el compromiso de satisfacer los requisitos del cliente y mejorar continuamente la eficacia de su sistema de gestion" +
        " de la calidad.",
      objC1: "Satisfacer los requisitos del cliente.",
      objC2:
        "Certificar el sistema de gestion de calidad bajo la norma ISO-9001.",
      objC3: "Mejorar la competencia del personal.",
      p_SeguridadyMedioAm:
        "Dobladora y Cortadora Santafé S.A.S acepta su responsabilidad por la protección integral de sus funcionarios," +
        " clientes y medio ambiente.",
      objES1: "Reducir los riesgos laborales.",
      objES2: "Prevenir la aparición de Enfermedades Profesionales.",
      objES3:
        "Realizar actividades de prevención en salud ocupacional, seguridad industrial y medio ambiente.",
      objES4:
        "Capacitar al personal para la respuesta oportuna ante emergencias.",
      objES5: "Minimizar los impactos generados al medio ambiente.",
    };
  },
};
</script>
<style>
#historia {
  border: solid white 1px;
  font-family: Cambria, Cochin, Georgia, Times, "Times New Roman", serif;
  font-size: 20px;
  margin-left: 20px;
  margin-right: 20px;
  margin-bottom: 10px;
  margin-top: 10px;
}
.estrategia2 {
  margin-left: 20px;
  margin-right: 20px;
  margin-bottom: 10px;
  margin-top: 10px;
}

.card p {
  font-size: 13px;
}

.estrategia {
  margin-left: 20px;
  margin-right: 20px;
  margin-bottom: 10px;
  margin-top: 10px;
}
</style>