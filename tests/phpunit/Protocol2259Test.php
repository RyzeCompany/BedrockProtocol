<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use PHPUnit\Framework\TestCase;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

final class Protocol2259Test extends TestCase{
	public function testNetworkSettingsAddsOneSctpProfileByte() : void{
		$packet = NetworkSettingsPacket::create(1, 0, false, 0, 0.0);
		$previous = new ByteBufferWriter();
		$current = new ByteBufferWriter();
		$packet->encode($previous, 2225);
		$packet->encode($current, 2259);
		self::assertSame($previous->getData() . "\x01", $current->getData());
		$decoded = new NetworkSettingsPacket();
		$reader = new ByteBufferReader($current->getData());
		$decoded->decode($reader, 2259);
		self::assertSame(1, $decoded->sctpRecoveryProfile);
		self::assertSame(0, $reader->getUnreadLength());
	}

	public function testArmorVisibilityUsesMojangPacketId() : void{
		$packet = PacketPool::getInstance()->getPacketById(364);
		self::assertInstanceOf(PlayerToggleArmorVisibilityRequestPacket::class, $packet);
		$packet->hideArmor = true;
		$out = new ByteBufferWriter();
		$packet->encode($out, 2259);
		self::assertSame("\xec\x02\x01", $out->getData());
	}
}
