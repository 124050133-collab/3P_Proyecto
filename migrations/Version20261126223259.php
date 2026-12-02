<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126223259 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE diagnosticos_academicos (id INT AUTO_INCREMENT NOT NULL, evaluated_at DATETIME NOT NULL, ml_risk_score DOUBLE PRECISION NOT NULL, ml_risk_category VARCHAR(30) NOT NULL, active_situations JSON NOT NULL, triggered_rules JSON NOT NULL, recommendations JSON NOT NULL, llm_feedback LONGTEXT DEFAULT NULL, student_id INT NOT NULL, INDEX IDX_A39747DCB944F1A (student_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE estudiantes (id INT AUTO_INCREMENT NOT NULL, matricula VARCHAR(20) NOT NULL, name VARCHAR(150) NOT NULL, email VARCHAR(120) NOT NULL, quarter INT NOT NULL, overall_average DOUBLE PRECISION NOT NULL, failed_courses_count INT NOT NULL, missing_prerequisites_count INT NOT NULL, attendance_rate DOUBLE PRECISION NOT NULL, partial_exam1 DOUBLE PRECISION NOT NULL, partial_exam2 DOUBLE PRECISION NOT NULL, tasks_delivery_rate DOUBLE PRECISION NOT NULL, weekly_study_hours INT NOT NULL, works_jobs TINYINT NOT NULL, has_study_plan TINYINT NOT NULL, study_method VARCHAR(50) NOT NULL, emotional_stress_level VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_B3522F6115DF1885 (matricula), UNIQUE INDEX UNIQ_B3522F61E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE estudiantes_grupos (student_id INT NOT NULL, group_id INT NOT NULL, INDEX IDX_6B442810CB944F1A (student_id), INDEX IDX_6B442810FE54D947 (group_id), PRIMARY KEY (student_id, group_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE grupos (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, term VARCHAR(50) NOT NULL, teacher_id INT NOT NULL, subject_id INT NOT NULL, INDEX IDX_45842FE41807E1D (teacher_id), INDEX IDX_45842FE23EDC87 (subject_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE materias (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, name VARCHAR(150) NOT NULL, credits INT NOT NULL, quarter INT NOT NULL, prerequisite_code VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_F1B6786077153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profesores (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, email VARCHAR(100) NOT NULL, payroll_number VARCHAR(50) NOT NULL, department VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_29C62D8CE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE diagnosticos_academicos ADD CONSTRAINT FK_A39747DCB944F1A FOREIGN KEY (student_id) REFERENCES estudiantes (id)');
        $this->addSql('ALTER TABLE estudiantes_grupos ADD CONSTRAINT FK_6B442810CB944F1A FOREIGN KEY (student_id) REFERENCES estudiantes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE estudiantes_grupos ADD CONSTRAINT FK_6B442810FE54D947 FOREIGN KEY (group_id) REFERENCES grupos (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE grupos ADD CONSTRAINT FK_45842FE41807E1D FOREIGN KEY (teacher_id) REFERENCES profesores (id)');
        $this->addSql('ALTER TABLE grupos ADD CONSTRAINT FK_45842FE23EDC87 FOREIGN KEY (subject_id) REFERENCES materias (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE diagnosticos_academicos DROP FOREIGN KEY FK_A39747DCB944F1A');
        $this->addSql('ALTER TABLE estudiantes_grupos DROP FOREIGN KEY FK_6B442810CB944F1A');
        $this->addSql('ALTER TABLE estudiantes_grupos DROP FOREIGN KEY FK_6B442810FE54D947');
        $this->addSql('ALTER TABLE grupos DROP FOREIGN KEY FK_45842FE41807E1D');
        $this->addSql('ALTER TABLE grupos DROP FOREIGN KEY FK_45842FE23EDC87');
        $this->addSql('DROP TABLE diagnosticos_academicos');
        $this->addSql('DROP TABLE estudiantes');
        $this->addSql('DROP TABLE estudiantes_grupos');
        $this->addSql('DROP TABLE grupos');
        $this->addSql('DROP TABLE materias');
        $this->addSql('DROP TABLE profesores');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
