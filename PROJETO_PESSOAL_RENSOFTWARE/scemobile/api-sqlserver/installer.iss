#define MyAppName "API SQL Server"
#define MyAppVersion "1.0.0"
#define MyAppPublisher "Sua Empresa"
#define MyAppExeName "api-sqlserver.exe"

[Setup]
AppId={{YOUR-GUID-HERE}}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
AppPublisher={#MyAppPublisher}
DefaultDirName={commonpf}\ApiSqlServer
DefaultGroupName={#MyAppName}
OutputDir=instalador
OutputBaseFilename=setup-api-sqlserver
Compression=lzma
SolidCompression=yes
PrivilegesRequired=admin

[Languages]
Name: "brazilianportuguese"; MessagesFile: "compiler:Languages\BrazilianPortuguese.isl"

[Files]
Source: "dist\api-sqlserver.exe"; DestDir: "{app}"; Flags: ignoreversion
Source: "dist\node_modules\*"; DestDir: "{app}\node_modules"; Flags: ignoreversion recursesubdirs
Source: "service.js"; DestDir: "{app}"; Flags: ignoreversion
Source: "ecosystem.config.js"; DestDir: "{app}"; Flags: ignoreversion
Source: "admin.html"; DestDir: "{app}"; Flags: ignoreversion

[Icons]
Name: "{group}\Gerenciador API SQL Server"; Filename: "{sys}\cmd.exe"; Parameters: "/c start """" ""{app}\admin.html"""; WorkingDir: "{app}"

[Run]
Filename: "npm.cmd"; Parameters: "install -g pm2"; Flags: runhidden; StatusMsg: "Instalando PM2..."
Filename: "node.exe"; Parameters: """{app}\service.js"" ""{code:GetDBServer}"" ""{code:GetDBName}"" ""{code:GetAPIHost}"" ""{code:GetAPIPort}"""; Flags: runhidden; StatusMsg: "Instalando serviço..."

[Code]
var
  DBServerPage: TInputQueryWizardPage;
  DBNamePage: TInputQueryWizardPage;
  APIHostPage: TInputQueryWizardPage;
  APIPortPage: TInputQueryWizardPage;

procedure InitializeWizard;
begin
  DBServerPage := CreateInputQueryPage(wpWelcome,
    'Configuração do Servidor', 'Configuração do SQL Server',
    'Por favor, insira as informações do servidor SQL:');
  DBServerPage.Add('Endereço do Servidor:', False);

  DBNamePage := CreateInputQueryPage(DBServerPage.ID,
    'Nome do Banco', 'Configuração do Banco de Dados',
    'Por favor, insira o nome do banco de dados:');
  DBNamePage.Add('Nome do Banco:', False);

  APIHostPage := CreateInputQueryPage(DBNamePage.ID,
    'Host da API', 'Configuração da API',
    'Por favor, insira o host da API:');
  APIHostPage.Add('Host:', False);
  APIHostPage.Values[0] := 'localhost';

  APIPortPage := CreateInputQueryPage(APIHostPage.ID,
    'Porta da API', 'Configuração da Porta',
    'Por favor, insira a porta da API:');
  APIPortPage.Add('Porta:', False);
  APIPortPage.Values[0] := '3000';
end;

function GetDBServer(Param: String): String;
begin
  Result := DBServerPage.Values[0];
end;

function GetDBName(Param: String): String;
begin
  Result := DBNamePage.Values[0];
end;

function GetAPIHost(Param: String): String;
begin
  Result := APIHostPage.Values[0];
end;

function GetAPIPort(Param: String): String;
begin
  Result := APIPortPage.Values[0];
end; 