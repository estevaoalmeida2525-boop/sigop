<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\Obra;
use App\Models\Monitoramento;
use App\Models\Alerta;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample empresas
        $empresa1 = Empresa::create([
            'nome' => 'Construtora ABC Ltda',
            'email' => 'contato@construtoraabc.com',
            'telefone' => '+244 923 456 789',
            'endereco' => 'Rua das Flores, 123, Luanda',
            'status' => 'ativo'
        ]);

        $empresa2 = Empresa::create([
            'nome' => 'Engenharia XYZ S.A.',
            'email' => 'info@engenhariaxyz.com',
            'telefone' => '+244 912 345 678',
            'endereco' => 'Avenida da Paz, 456, Benguela',
            'status' => 'ativo'
        ]);

        // Create sample obras
        $obra1 = Obra::create([
            'nome' => 'Construção da Escola Primária Central',
            'descricao' => 'Construção de uma escola primária com 12 salas de aula, refeitório e área de recreação',
            'provincia' => 'Luanda',
            'estado' => 'em_andamento',
            'empresa_id' => $empresa1->id,
            'latitude' => -8.8147,
            'longitude' => 13.2302,
            'data_inicio' => '2024-01-15',
            'data_fim' => '2024-12-15'
        ]);

        $obra2 = Obra::create([
            'nome' => 'Reforma do Hospital Regional',
            'descricao' => 'Reforma completa do hospital regional incluindo novas alas e equipamentos médicos',
            'provincia' => 'Benguela',
            'estado' => 'planejada',
            'empresa_id' => $empresa2->id,
            'latitude' => -12.5767,
            'longitude' => 13.4055,
            'data_inicio' => '2024-03-01',
            'data_fim' => '2025-02-28'
        ]);

        $obra3 = Obra::create([
            'nome' => 'Pavimentação da Estrada Nacional 100',
            'descricao' => 'Pavimentação de 50km da estrada nacional com melhorias na sinalização',
            'provincia' => 'Huambo',
            'estado' => 'concluida',
            'empresa_id' => $empresa1->id,
            'latitude' => -12.7761,
            'longitude' => 15.7392,
            'data_inicio' => '2023-06-01',
            'data_fim' => '2024-05-30'
        ]);

        // Create sample monitoramentos
        Monitoramento::create([
            'obra_id' => $obra1->id,
            'data' => '2024-03-15',
            'qualidade' => 8,
            'degradacao' => 'baixa',
            'notas' => 'Progresso satisfatório, materiais de boa qualidade'
        ]);

        Monitoramento::create([
            'obra_id' => $obra1->id,
            'data' => '2024-04-01',
            'qualidade' => 7,
            'degradacao' => 'media',
            'notas' => 'Alguns atrasos devido ao mau tempo, mas recuperando'
        ]);

        // Create sample alertas
        Alerta::create([
            'obra_id' => $obra1->id,
            'tipo' => 'atraso',
            'mensagem' => 'A obra está com 15 dias de atraso em relação ao cronograma previsto',
            'status' => 'ativo',
            'data' => '2024-04-10'
        ]);

        Alerta::create([
            'obra_id' => $obra2->id,
            'tipo' => 'garantia',
            'mensagem' => 'Período de garantia da obra está terminando em 30 dias',
            'status' => 'ativo',
            'data' => '2024-04-05'
        ]);

        // Create sample users
        $fiscal = User::create([
            'name' => 'João Silva',
            'email' => 'fiscal@sigop.gov.ao',
            'password' => bcrypt('password'),
        ]);
        $fiscal->assignRole('fiscal');

        $empresaUser = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@construtoraabc.com',
            'password' => bcrypt('password'),
        ]);
        $empresaUser->assignRole('empresa');

        $publicUser = User::create([
            'name' => 'Carlos Oliveira',
            'email' => 'carlos@email.com',
            'password' => bcrypt('password'),
        ]);
        $publicUser->assignRole('usuario_normal');
    }
}
