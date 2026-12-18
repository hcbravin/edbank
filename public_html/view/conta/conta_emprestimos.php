<div class="row justify-content-center">

    <!-- Meus emprestimos -->
    <div class="col-12 col-sm-10 col-md-8 mb-5">
        <div class="infomain bd-1 bd-primary shadow-md mb-2">
            <i class="bi bi-calculator me-1"></i> Meus Empréstimos
        </div>


        <?php foreach ($Conta->getEmprestimo() as $KeyE => $ViewE) { ?>
            <div class="card card-hover mb-2">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex">
                            <div class="border-end me-2 pe-2">
                                <div class="text-muted small">Contrato</div>
                                <div class="fw-bold fs-5"><?= BaseEL_encode($ViewE['emp_id']); ?></div>
                            </div>
                            <div>
                                <div class="text-muted small mb-1">Valor contratado</div>
                                <div class="valor-destaque mb-1"><?= number_format($ViewE['emp_valor'], 2, ',', '.'); ?></div>
                            </div>
                        </div>
                        <span class="badge text-bg-<?= $ViewE['emp_ativo'] ? 'success' : 'secondary';?>"><?= $ViewE['emp_ativo'] ? 'ATIVO' : 'ENCERRADO';?></span>
                    </div>
                    <hr>
                    <div class="row text-center g-2 mb-3">
                        <div class="col-4">
                            <div class="text-muted small">Taxa</div>
                            <div class="fw-semibold"><?= $ViewE['emp_taxa']; ?> a.m.</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Parcelas</div>
                            <div class="fw-semibold"><?= $ViewE['emp_parcelas']; ?>x</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Prestação</div>
                            <div class="fw-semibold"><?= number_format($ViewE['emp_prestacao'], 2, ',', '.'); ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Progresso</span>
                        <span><?= $ViewE['emp_parcela']; ?>/<?= $ViewE['emp_parcelas']; ?> (<?= $ViewE['emp_pct']; ?>%)</span>
                    </div>
                    <div class="progress progresso">
                        <div class="progress-bar bg-<?= $ViewE['emp_ativo'] ? 'success' : 'secondary'; ?>"
                            role="progressbar" style="width:<?= $ViewE['emp_pct']; ?>%"
                            aria-valuenow="<?= $ViewE['emp_pct']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Banner -->
    <div class="col-12 col-sm-10 col-md-8 mb-2 text-center">
        <img src="/images/banner_emprestimo_page_smartphone.png" alt="Novo Emprestimo" class="d-sm-none w-100" loading="lazy">
        <img src="/images/banner_emprestimo_page_widescreen.png" alt="Novo Emprestimo" class="d-none d-sm-block w-100" loading="lazy">
    </div>


    <!-- Realize um novo empréstimo -->
    <div class="col-12 col-sm-10 col-md-8">
        <form action="/exe/conta/emprestimo" method="post">

            <!-- Card Principal do Formulário -->
            <div class="card shadow-md mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-calculator me-2"></i>
                    Simulador de Empréstimo Pessoal
                </div>
                <div class="card-body p-4">
                    <div class="row">

                        <!-- Valor do Empréstimo -->
                        <div class="col-12 mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-cash-coin me-2 text-primary"></i>
                                Quanto você precisa?
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">R$</span>
                                <input type="number" name="emprestimoValor" class="form-control" id="EmprestimoSimularValor" value="5000" min="1000" max="50000" step="500">
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <small class="text-muted">Mínimo: R$ 1.000</small>
                                <small class="text-muted">Máximo: R$ <?= number_format($EmpMax, 0, ',', '.'); ?></small>
                            </div>

                            <!-- Slider -->
                            <input type="range" class="form-range mt-2" id="EmprestimoSimularBarra" min="1000" max="<?= $EmpMax; ?>" step="500" value="<?= $EmpMax < 5000 ? $EmpMax : 5000; ?>">
                        </div>

                        <!-- Prazo -->
                        <div class="col-12 col-sm-6 mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-calendar-week me-2 text-primary"></i>
                                Prazo para pagar
                            </label>
                            <select class="form-select form-select-lg" id="EmprestimoSimularPrazo" name="emprestimoPrazo">
                                <option value="6">6 meses (0,5 anos)</option>
                                <option value="12" selected>12 meses (1 ano)</option>
                                <option value="18">18 meses (1,5 anos)</option>
                                <option value="24">24 meses (2 anos)</option>
                                <option value="36">36 meses (3 anos)</option>
                                <option value="48">48 meses (4 anos)</option>
                                <option value="60">60 meses (5 anos)</option>
                            </select>
                        </div>


                        <!-- Opções adicionais (pegadinhas) -->
                        <div class="col-12 col-sm-6 mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-shield-plus me-2 text-primary"></i>
                                Produtos Opcionais
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="tarifaCadastro" name="tarifaCadastro" checked>
                                <label class="form-check-label" for="tarifaCadastro">
                                    <span class="text-danger">⚠</span> Tarifa de Cadastro
                                    <small class="text-muted d-block">Consiste em 0,5% do valor do contrato. O parcelamento da Tarifa pode ser feito anexando seu valor ao próprio contrato. Caso não seja parcelada a sua tarifa irá ser debitada em conta.</small>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Resultado da Simulação -->
            <div class="card shadow-md mb-4" id="resultadoCard">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-graph-up me-2"></i>
                    Resultado da Simulação
                </div>
                <div class="card-body">
                    <!-- Taxa de Juros (com pegadinha) -->
                    <div class="row align-items-center mb-4">
                        <div class="col-8">
                            <span class="text-muted">Taxa de Juros:</span>
                        </div>
                        <div class="col-4 text-end">
                            <span class="badge bg-info fs-6" id="EmprestimoTaxaMensal" data-eb-taxamensal="<?= $Taxa; ?>"><?= $Taxa; ?>% a.m.</span>
                        </div>
                        <div class="col-12">
                            <small class="text-danger" id="EmprestimoTaxaAnual" data-eb-taxaanual="<?= $Taxa * 12; ?>">(equivalente a <?= $Taxa * 12; ?>% a.a.)</small>
                        </div>
                    </div>

                    <!-- Valores principais -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card text-center border-primary">
                                <div class="card-body p-3">
                                    <small class="text-muted">Valor das Parcelas</small>
                                    <h4 class="text-primary mb-0" id="EmprestimoResultadoValorParcela">R$ 0,00</h4>
                                    <small class="text-muted" id="EmprestimoResultadoNumeroParcelas">12 parcelas</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card text-center border-success">
                                <div class="card-body p-3">
                                    <small class="text-muted">Total a Pagar</small>
                                    <h4 class="text-success mb-0" id="EmprestimoResultadoTotalPagar">R$ 0,00</h4>
                                    <small class="text-muted" id="EmprestimoResultadoJuros">Juros: R$ 0,00</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alertas importantes (pegadinhas) -->
            <div class="mb-4">
                <div class="alert alert-warning border-warning">
                    <div class="d-flex">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>
                            <h6 class="alert-heading">Importante ler antes de contratar:</h6>
                            <ul class="mb-0 small">
                                <li>Taxa de juros sujeita a alteração sem aviso prévio</li>
                                <li>O CET inclui todas as despesas da operação de crédito</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="infomain my-2 bd-1 bd-warning">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="EmprestimoCheckSimulacao">
                    <label class="form-check-label" for="EmprestimoCheckSimulacao">
                        Estou ciente dos valores simulados, dos juros apresentados e do CET informado. Estou ciente que esta é uma simulação educacional e que a contratação do empréstimo está sujeita à análise de crédito. Deste modo, desejo continuar com a contratação do crédito simulado.
                    </label>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="d-grid gap-2 mb-5">
                <button class="btn btn-success btn-lg" type="submit" disabled id="EmprestimoBtnContratar">
                    <i class="bi bi-check-circle me-2"></i>
                    Solicitar Empréstimo
                </button>
                <input type="hidden" name="conta" value="<?= $URI[1]; ?>">
                <?= Token(); ?>
            </div>

            <!-- Perguntas Frequentes -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="bi bi-question-circle me-2"></i>
                        Perguntas Frequentes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="accordion" id="faqEmprestimo">
                        <!-- Pergunta 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    O que é CET?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqEmprestimo">
                                <div class="accordion-body">
                                    CET significa Custo Efetivo Total. É o valor que inclui não só os juros, mas também todas as taxas, impostos e despesas da operação de crédito. É o melhor indicador para comparar empréstimos.
                                </div>
                            </div>
                        </div>

                        <!-- Pergunta 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Posso quitar antecipadamente?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqEmprestimo">
                                <div class="accordion-body">
                                    Sim! A quitação antecipada dá direito à redução proporcional dos juros. Porém, algumas instituições cobram multa de 3% sobre o saldo devedor (verifique no contrato).
                                </div>
                            </div>
                        </div>

                        <!-- Pergunta 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    O que acontece se eu atrasar?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqEmprestimo">
                                <div class="accordion-body">
                                    Em caso de atraso, são cobrados: multa de 2% sobre o valor da parcela, juros de mora de 1% ao mês e correção monetária. Além disso, seu nome pode ser negativado após 90 dias.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Aviso legal -->
            <div class="text-center mt-4 mb-4">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Esta é uma simulação educacional. Taxas e condições podem variar conforme análise de crédito.
                </small>
            </div>
        </form>
    </div>
</div>