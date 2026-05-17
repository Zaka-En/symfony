<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260517160343 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE lista_reproduccion (id BINARY(16) NOT NULL, nombre VARCHAR(255) NOT NULL, descripcion LONGTEXT DEFAULT NULL, fecha_creacion DATETIME NOT NULL, usuario_id BINARY(16) NOT NULL, INDEX IDX_DF870A5ADB38439E (usuario_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE lista_reproduccion_pelicula (lista_reproduccion_id BINARY(16) NOT NULL, pelicula_id BINARY(16) NOT NULL, INDEX IDX_851998538E599080 (lista_reproduccion_id), INDEX IDX_8519985370713909 (pelicula_id), PRIMARY KEY (lista_reproduccion_id, pelicula_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pelicula (id BINARY(16) NOT NULL, titulo VARCHAR(255) NOT NULL, descripcion LONGTEXT NOT NULL, duracion_min INT NOT NULL, fecha_estreno DATE NOT NULL, pais VARCHAR(100) NOT NULL, clasificacion_edad VARCHAR(50) NOT NULL, portada_url VARCHAR(500) NOT NULL, audios JSON NOT NULL, subtitulos JSON NOT NULL, generos JSON NOT NULL, ruta_archivo VARCHAR(500) NOT NULL, formato_video VARCHAR(50) NOT NULL, suscripcion_id BINARY(16) DEFAULT NULL, INDEX IDX_73BC7095189E045D (suscripcion_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE suscripcion (id BINARY(16) NOT NULL, fecha_inicio DATE NOT NULL, fecha_fin DATE NOT NULL, precio_mensual NUMERIC(8, 2) NOT NULL, tipo_plan VARCHAR(50) NOT NULL, estado VARCHAR(50) NOT NULL, usuario_id BINARY(16) NOT NULL, INDEX IDX_497FA0DB38439E (usuario_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE usuario (id BINARY(16) NOT NULL, email VARCHAR(180) NOT NULL, password_hash VARCHAR(255) NOT NULL, nombre VARCHAR(100) NOT NULL, fecha_registro DATETIME NOT NULL, metodo_pago_enmascarado VARCHAR(255) DEFAULT NULL, estado VARCHAR(50) NOT NULL, metodo_pago_tipo VARCHAR(50) DEFAULT NULL, UNIQUE INDEX UNIQ_2265B05DE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE visionado (id BINARY(16) NOT NULL, fecha DATETIME NOT NULL, terminada TINYINT NOT NULL, marca_tiempo_min INT NOT NULL, valoracion INT DEFAULT NULL, origen VARCHAR(50) NOT NULL, usuario_id BINARY(16) NOT NULL, pelicula_id BINARY(16) NOT NULL, INDEX IDX_D7D9294DB38439E (usuario_id), INDEX IDX_D7D929470713909 (pelicula_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE lista_reproduccion ADD CONSTRAINT FK_DF870A5ADB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula ADD CONSTRAINT FK_851998538E599080 FOREIGN KEY (lista_reproduccion_id) REFERENCES lista_reproduccion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula ADD CONSTRAINT FK_8519985370713909 FOREIGN KEY (pelicula_id) REFERENCES pelicula (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE pelicula ADD CONSTRAINT FK_73BC7095189E045D FOREIGN KEY (suscripcion_id) REFERENCES suscripcion (id)');
        $this->addSql('ALTER TABLE suscripcion ADD CONSTRAINT FK_497FA0DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE visionado ADD CONSTRAINT FK_D7D9294DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE visionado ADD CONSTRAINT FK_D7D929470713909 FOREIGN KEY (pelicula_id) REFERENCES pelicula (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE lista_reproduccion DROP FOREIGN KEY FK_DF870A5ADB38439E');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula DROP FOREIGN KEY FK_851998538E599080');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula DROP FOREIGN KEY FK_8519985370713909');
        $this->addSql('ALTER TABLE pelicula DROP FOREIGN KEY FK_73BC7095189E045D');
        $this->addSql('ALTER TABLE suscripcion DROP FOREIGN KEY FK_497FA0DB38439E');
        $this->addSql('ALTER TABLE visionado DROP FOREIGN KEY FK_D7D9294DB38439E');
        $this->addSql('ALTER TABLE visionado DROP FOREIGN KEY FK_D7D929470713909');
        $this->addSql('DROP TABLE lista_reproduccion');
        $this->addSql('DROP TABLE lista_reproduccion_pelicula');
        $this->addSql('DROP TABLE pelicula');
        $this->addSql('DROP TABLE suscripcion');
        $this->addSql('DROP TABLE usuario');
        $this->addSql('DROP TABLE visionado');
    }
}
