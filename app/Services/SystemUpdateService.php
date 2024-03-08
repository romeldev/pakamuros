<?php

namespace App\Services;

use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SystemUpdateService
{
	public $gitUsername = 'romeldev';

	public $gitToken = 'glpat-Lq62WJePsB-Lu1_SsLuH';

	public function getOrigin()
	{
		$res = $this->gitExec('git remote get-url origin');
		if(!$res['success']) return null;

		$url = explode('https://', $res['data'])[1];
		return 'https://' . urlencode($this->gitUsername) . ':' . urlencode($this->gitToken) . '@'.$url;
	}

	public function update()
	{
		$origin = $this->getOrigin();
		$res = $this->gitExec("git pull {$origin} master");
		$error = $res['error']?? null;
		if($error) {
			return [
				'success' => false,
				'message' => $error
			];
		}else {
			return [
				'success' => true,
				'message' => 'System updated!'
			];
		}
	}

	public function checkUpdates()
	{

	}

	public function checkForUpdates()
	{
		$origin = $this->getOrigin();

		$res = $this->gitExec("git fetch {$origin} master");
		if(!$res['success']) return $res;

		$res = $this->gitExec('git rev-parse HEAD');
		if(!$res['success']) return $res;
		$hashLocal = $res['data'];

		$res = $this->gitExec('git rev-parse @{u}');
		if(!$res['success']) return $res;
		$hashRemote = $res['data'];

		dd($hashLocal, $hashRemote);

		// $res = $this->gitExec("git log -3 origin/master");
		// if(!$res['success']) return $res;
		// $commits = $this->decodeLogs($res['data']);

		$lastCommitHash = isset($commits[0])? $commits[0]['hash']: null;

		return [
			'updated' => $currentCommitHash == $lastCommitHash,
			'hashLo' => $currentCommitHash,
			'lastCommitHash' => $lastCommitHash,
			'commits' => $commits
		];
	}

	public function decodeLogs($data)
	{
		$lines = explode("\n", trim($data));

		$items = [];
		
		foreach($lines as $line)
		{
			if (strpos($line, 'commit ') === 0) {
				$items[] = [
					'hash' => trim(explode('commit', $line)[1]),
				];
			}
		}

		return $items;
	}

	public function gitExec($cmd)
	{
		$cmdArray = explode(' ', $cmd);
		$process = new Process($cmdArray);
		try {
			$process->mustRun();
			$output = $process->getOutput();
			$output = trim($output);
			return [
				'success' => true,
				'data' => $output
			];
		} catch (ProcessFailedException $exception) {
			return [
				'success' => true,
				'error' => $exception->getMessage()
			];
		}
	}
}
