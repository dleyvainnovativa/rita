<!-- Review & Submit -->
<script src="https://js.stripe.com/v3/"></script>

<div class="tab-pane fade" id="pane-review" role="tabpanel" aria-labelledby="tab-review">
    <div class="container py-2">
        <div class="py-4 text-center">
            <h3 class="fw-bold"><i class="fas fa-check-circle me-2 text-primary"></i> Resumen de Solicitud</h3>
            <p class="text-muted">Verifica la información que subió antes de mandar la solicitud</p>
        </div>

        <div class="row g-4 pb-5">
            <div class="col-12">
                <div class="card card-dark border border-dark">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-user me-2 text-primary" aria-hidden="true"></i> Datos del Solicitante</h5>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <p><b>Nombre: </b><span id="review_name">Angel Samuel Chavez Camacho</span></p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p><b>Correo electrónico: </b><span id="review_email">gestion.documental@sistemascontino.com.mx</span></p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p><b>Días disponibles: </b><span id="review_days">4</span></p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p><b>Departamento: </b><span id="review_department">Tecnologias de la información</span></p>
                            </div>
                            <div class="col-12 col-md-6">
                                <p><b>Puesto: </b><span id="review_position">Desarrollador IBM</span></p>
                            </div>
                            <div class="col-12 col-md-6 d-none">
                                <p><b>Puesto: </b><span id="review_payment">Quincenal</span></p>
                            </div>
                            <div class="col-12 col-md-6 d-none">
                                <p><b>Puesto: </b><span id="review_shift">Matutino</span></p>
                            </div>
                            <div class="col-12 col-md-6 d-none">
                                <p><b>Team Leader: </b><span id="review_team_leader">Elias Castellanos</span></p>
                            </div>
                            <div class="col-12 col-md-6 d-none">
                                <p><b>Correo Leader: </b><span id="review_team_leader_email">acontisign@gmail.com</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 mx-auto">
                <div class="card card-dark border border-dark h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-list me-2 text-primary" aria-hidden="true"></i> Lista de Productos</h5>

                        <div class="table-responsive">
                            <table id="preview-table" class="table table-hover align-middle rounded text-bg-dark"
                                data-pagination="true">
                                <thead class="">
                                    <tr>
                                        <th data-field="name">Nombre de Producto</th>
                                        <th data-field="category">Categoría</th>
                                        <th data-field="quantity" class="text-center">Cantidad</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="form-check pt-4">
                    <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                    <label class="form-check-label text-primary" for="checkDefault">
                        Aceptar términos y condiciones
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="mx-auto fixed-bottom bg-dark py-3 shadow">
        <div class="container">
            <div class="container">
                <div class="row g-2">
                    <div class="col-md-auto col-5">
                        <button type="button" class="btn btn-outline-primary w-100" data-prev="tab-services">Anterior</button>
                    </div>
                    <div class="col-md-auto col-7 ms-auto">
                        <button type="button" class="btn btn-primary w-100" id="send_request"
                            data-next="tab-review">Solicitar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>