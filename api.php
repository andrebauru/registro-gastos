<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['authenticated'])) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Não autenticado.']);
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Response;
use App\Services\ContasPagarService;
use App\Services\ContasReceberService;
use App\Services\GastosService;
use App\Services\SettingsService;
use App\Services\UploadService;
use App\Repositories\ContasPagarRepository;
use App\Repositories\ContasReceberRepository;
use App\Repositories\GastosRepository;

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $resource = $_GET['resource'] ?? '';
    $id       = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int) $_GET['id'] : null;
    $action   = $_GET['action'] ?? '';
    $method   = $_SERVER['REQUEST_METHOD'];
    $body     = (array) (json_decode(file_get_contents('php://input'), true) ?? []);

    match ($resource) {
        'contas-pagar'   => routeContasPagar($method, $id, $action, $body),
        'contas-receber' => routeContasReceber($method, $id, $action, $body),
        'gastos'         => routeGastos($method, $id, $action, $body),
        'dashboard'      => routeDashboard(),
        'settings'       => routeSettings($method, $body),
        default          => Response::error('Recurso não encontrado.', 404),
    };
} catch (\InvalidArgumentException $e) {
    Response::error($e->getMessage(), 422);
} catch (\RuntimeException $e) {
    $code = $e->getCode();
    Response::error($e->getMessage(), ($code >= 400 && $code < 600) ? $code : 500);
} catch (\Throwable $e) {
    error_log('[RegistroDeGastos] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    Response::error('Erro interno do servidor.', 500);
}

// ------------------------------------------------------------------
// Helpers
// ------------------------------------------------------------------

function enrichWithImageCount(array $items, string $resource): array
{
    $uploader = new UploadService($resource);
    foreach ($items as &$item) {
        $item['image_count'] = $uploader->countImages((int) $item['id']);
    }
    unset($item);
    return $items;
}

function routeUpload(string $resource, string $method, ?int $id): void
{
    if ($id === null) {
        Response::error('ID obrigatório para operações de anexo.', 400);
        return;
    }

    $service = new UploadService($resource);

    if ($method === 'GET') {
        Response::success(['files' => $service->listImages($id)]);
    } elseif ($method === 'POST') {
        $filename = $service->upload($id, $_FILES['image'] ?? []);
        Response::success(['filename' => $filename], 201);
    } elseif ($method === 'DELETE') {
        $filename = $_GET['file'] ?? '';
        $service->deleteImage($id, $filename);
        Response::success(['message' => 'Imagem excluída.']);
    } else {
        Response::error('Método não permitido.', 405);
    }
}

// ------------------------------------------------------------------
// Handlers de rota
// ------------------------------------------------------------------

function routeContasPagar(string $method, ?int $id, string $action, array $body): void
{
    $service = new ContasPagarService(new ContasPagarRepository());

    if ($action === 'summary') { Response::success($service->summary()); return; }

    if ($action === 'prorrogar' && $method === 'PUT' && $id !== null) {
        $service->prorrogar($id);
        Response::success(['message' => 'Conta prorrogada para o próximo mês.']);
        return;
    }

    if ($action === 'upload') { routeUpload('contas-pagar', $method, $id); return; }

    if ($method === 'GET') {
        if ($id !== null) {
            Response::success($service->get($id));
        } else {
            Response::success(enrichWithImageCount($service->list($_GET), 'contas-pagar'));
        }
    } elseif ($method === 'POST') {
        Response::success(['id' => $service->create($body)], 201);
    } elseif ($method === 'PUT' && $id !== null) {
        $service->update($id, $body);
        Response::success(['message' => 'Conta atualizada com sucesso.']);
    } elseif ($method === 'DELETE' && $id !== null) {
        $service->delete($id);
        Response::success(['message' => 'Conta excluída com sucesso.']);
    } else {
        Response::error('Método não permitido.', 405);
    }
}

function routeContasReceber(string $method, ?int $id, string $action, array $body): void
{
    $service = new ContasReceberService(new ContasReceberRepository());

    if ($action === 'summary') { Response::success($service->summary()); return; }

    if ($action === 'prorrogar' && $method === 'PUT' && $id !== null) {
        $service->prorrogar($id);
        Response::success(['message' => 'Conta prorrogada para o próximo mês.']);
        return;
    }

    if ($action === 'upload') { routeUpload('contas-receber', $method, $id); return; }

    if ($method === 'GET') {
        if ($id !== null) {
            Response::success($service->get($id));
        } else {
            Response::success(enrichWithImageCount($service->list($_GET), 'contas-receber'));
        }
    } elseif ($method === 'POST') {
        Response::success(['id' => $service->create($body)], 201);
    } elseif ($method === 'PUT' && $id !== null) {
        $service->update($id, $body);
        Response::success(['message' => 'Conta atualizada com sucesso.']);
    } elseif ($method === 'DELETE' && $id !== null) {
        $service->delete($id);
        Response::success(['message' => 'Conta excluída com sucesso.']);
    } else {
        Response::error('Método não permitido.', 405);
    }
}

function routeGastos(string $method, ?int $id, string $action, array $body): void
{
    $service = new GastosService(new GastosRepository());

    if ($action === 'summary') { Response::success($service->summary()); return; }

    if ($action === 'upload') { routeUpload('gastos', $method, $id); return; }

    if ($method === 'GET') {
        if ($id !== null) {
            Response::success($service->get($id));
        } else {
            Response::success(enrichWithImageCount($service->list($_GET), 'gastos'));
        }
    } elseif ($method === 'POST') {
        Response::success(['id' => $service->create($body)], 201);
    } elseif ($method === 'PUT' && $id !== null) {
        $service->update($id, $body);
        Response::success(['message' => 'Gasto atualizado com sucesso.']);
    } elseif ($method === 'DELETE' && $id !== null) {
        $service->delete($id);
        Response::success(['message' => 'Gasto excluído com sucesso.']);
    } else {
        Response::error('Método não permitido.', 405);
    }
}

function routeSettings(string $method, array $body): void
{
    $service = new SettingsService();
    if ($method === 'GET') {
        Response::success($service->get());
    } elseif ($method === 'PUT') {
        $service->save($body);
        Response::success(['message' => 'Configurações salvas.']);
    } else {
        Response::error('Método não permitido.', 405);
    }
}

function routeDashboard(): void
{
    $pagarSummary   = (new ContasPagarService(new ContasPagarRepository()))->summary();
    $receberSummary = (new ContasReceberService(new ContasReceberRepository()))->summary();
    $gastosSummary  = (new GastosService(new GastosRepository()))->summary();

    // Saldo = A Receber − A Pagar − Gastos do mês
    $saldoProjetado = round(
        (float) ($receberSummary['total_pendente']  ?? 0)
      - (float) ($pagarSummary['total_pendente']    ?? 0)
      - (float) ($gastosSummary['total_mes_atual']  ?? 0),
        2
    );

    Response::success([
        'contas_pagar'    => $pagarSummary,
        'contas_receber'  => $receberSummary,
        'gastos'          => $gastosSummary,
        'saldo_projetado' => $saldoProjetado,
    ]);
}
