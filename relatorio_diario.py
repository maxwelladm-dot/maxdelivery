import mysql.connector
from fpdf import FPDF
from datetime import date

# 1. Conexão com o banco de dados do MaxDelivery
try:
    conexao = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="maxdelivery_db"
    )
    cursor = conexao.cursor()

    # 2. Busca os pedidos do dia
    # (Para o teste, vamos buscar todos os pedidos já feitos)
    cursor.execute("SELECT id, nome_cliente, total, status FROM pedidos")
    pedidos = cursor.fetchall()

    # 3. Criação do PDF Profissional
    pdf = FPDF()
    pdf.add_page()
    pdf.set_font("Arial", "B", 16)
    
    # Cabeçalho do Relatório
    pdf.cell(190, 10, "MaxDelivery - Relatório de Fechamento", ln=True, align="C")
    pdf.set_font("Arial", "", 12)
    pdf.cell(190, 10, f"Data: {date.today().strftime('%d/%m/%Y')}", ln=True, align="C")
    pdf.ln(10)

    # Tabela de Pedidos
    pdf.set_font("Arial", "B", 10)
    pdf.cell(20, 10, "ID", 1)
    pdf.cell(80, 10, "Cliente", 1)
    pdf.cell(50, 10, "Status", 1)
    pdf.cell(40, 10, "Valor (R$)", 1, ln=True)

    pdf.set_font("Arial", "", 10)
    total_faturado = 0

    for pedido in pedidos:
        pdf.cell(20, 10, f"#{pedido[0]}", 1)
        pdf.cell(80, 10, pedido[1], 1)
        pdf.cell(50, 10, pedido[3], 1)
        pdf.cell(40, 10, f"{pedido[2]:.2f}", 1, ln=True)
        total_faturado += float(pedido[2])

    # Rodapé com o Total
    pdf.ln(10)
    pdf.set_font("Arial", "B", 14)
    pdf.cell(190, 10, f"Faturamento Total: R$ {total_faturado:.2f}", ln=True, align="R")

    # 4. Salva o arquivo final
    nome_arquivo = f"fechamento_{date.today()}.pdf"
    pdf.output(nome_arquivo)
    print(f"✅ Sucesso! Relatório '{nome_arquivo}' gerado com sucesso.")

except mysql.connector.Error as erro:
    print(f"❌ Erro ao conectar ao banco: {erro}")

finally:
    if conexao.is_connected():
        cursor.close()
        conexao.close()