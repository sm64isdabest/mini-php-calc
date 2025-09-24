<?php

// IMPORTANDO OS CASOS DE TESTES DO PHPUNIT
use PHPUnit\Framework\TestCase;

// SEMPRE FAZER COM QUE A CLASSE HERDE 'TESTCASE'
class CalculadoraTest extends TestCase
{
    // RESPONSÁVEL POR INSTANCIAR A CLASSE CALCULADORA
    private $calculadora;
    /**
     * setUp - Método que serve para:
     * - Inicializar uma determinada execução antes de cada teste
     * - Evita duplicação de objetos ao realizar cada função de teste
     * - Utilizado também para realizar alguma configuração especifica antes de cada teste
     * - Semelhante ao _construct
     */
    protected function setUp(): void
    {
        $this->calculadora = new Calculadora();
    }

    // A FUNÇÃO ABAIXO IRÁ EXECUTAR UM TESTE - FORMA ATUAL
    #[\PHPUnit\Framework\Attributes\Test]
    /**
     * ANTIGAMENTE, FAZIAMOS...
     * - @test
     * - public function somaTest() {}
     */
    public function it_should_sum_two_numbers()
    {
        // Acessando o método soma para depois executar uma ação
        // $calculadora = new Calculadora();
        // Act => ação
        $sumResult = $this->calculadora->Soma(2, 2);

        // Assertions
        // Assert => verificação
        $this->assertEquals(4, $sumResult);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_subtract_two_numbers()
    {
        $subtractResult = $this->calculadora->Subtracao(5,2);
        $this->assertEquals(3, $subtractResult);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_multiply_two_numbers()
    {
        $multiplyResult = $this->calculadora->Multiplicacao(5,5);
        $this->assertEquals(25, $multiplyResult);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_should_divide_two_numbers()
    {
        $divideResult = $this->calculadora->Divisao(4,2);
        $this->assertEquals(2, $divideResult);
    }

    /**
     * public function somaTest() {
     * $calculadora = new Calculadora()
     * }
     * 
     * public function subtracaoTest() {
     * $calculadora = new Calculadora()
     * }
     * 
     * public function multiplicacaoTest() {
     * $calculadora = new Calculadora()
     * }
     * 
     * public function divisaoTest() {
     * $calculadora = new Calculadora()
     * }
     */

}

?>